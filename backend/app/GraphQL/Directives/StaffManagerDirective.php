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
 * Class StaffManagerDirective used to allow only staff managers to access the field.
 * @package App\GraphQL\Directives
 */
final class StaffManagerDirective extends BaseDirective implements FieldMiddleware
{
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
directive @staffManager(
    """
    Scopes
    """
    scopes: [String!]!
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
            $scopes = $this->directiveArgValue('scopes')
                // Throw in case of an invalid schema definition to remind the developer
                ?? throw new DefinitionException("Missing argument 'scopes' for directive '@staffManager'.");

            /** @var \App\Models\User user */
            $user = $context->user();
            $requiredPermissions = collect($scopes)->map(fn(string $scope) => "staff:$scope");
            if (
                // Unauthenticated users don't get to see anything
                ! $user
                || (
                    $user->role->key !== 'admin'
                    &&
                        $user->role->permissions()
                            ->whereIn('key', $requiredPermissions)
                            ->count() !== $requiredPermissions->count()
                )
            ) {
                throw new OperationNotAllowedException('You don\'t have the necessary permissions to perform this action.');
            }

            return $resolver($root, $args, $context, $resolveInfo);
        });
    }
}
