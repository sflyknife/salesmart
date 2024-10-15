<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use App\Exceptions\OperationNotAllowedException;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Exceptions\DefinitionException;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Support\Contracts\FieldMiddleware;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

/**
 * Class HasPermissionsDirective used to allow only users with the specified permissions to access the field.
 * @package App\GraphQL\Directives
 */
final class HasPermissionsDirective extends BaseDirective implements FieldMiddleware
{
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
directive @hasPermissions(
    """
    Permission keys
    """
    keys: [String!]!
) on FIELD_DEFINITION
GRAPHQL;
    }

    /**
     * Wrap around the final field resolver.
     *
     * @param  \Nuwave\Lighthouse\Schema\Values\FieldValue  $fieldValue
     * @param  \Closure  $next
     */
    public function handleField(FieldValue $fieldValue): void
    {
        $fieldValue->wrapResolver(fn(callable $resolver) => function (mixed $root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo) use ($resolver) {
            $permissions = $this->directiveArgValue('keys')
                // Throw in case of an invalid schema definition to remind the developer
                ?? throw new DefinitionException("Missing argument 'keys' for directive '@hasPermissions'.");

            /** @var \App\Models\User user */
            $user = $context->user();
            if (
                // Unauthenticated users don't get to see anything
                ! $user
                || (
                    $user->role->key !== 'admin'
                    &&
                        $user->role->permissions()
                            ->whereIn('key', $permissions)
                            ->count() !== count($permissions)
                )
            ) {
                throw new OperationNotAllowedException('You don\'t have the necessary permissions to perform this action.');
            }

            return $resolver($root, $args, $context, $resolveInfo);
        });
    }
}
