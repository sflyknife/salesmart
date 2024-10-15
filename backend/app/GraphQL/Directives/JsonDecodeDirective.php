<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;

/**
 * Class JsonDecodeDirective used to decode a JSON string into an object.
 * @package App\GraphQL\Directives
 */
final class JsonDecodeDirective extends BaseDirective implements FieldResolver
{
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
directive @jsonDecode on FIELD_DEFINITION
{
    hasId: Boolean
}
GRAPHQL;
    }

    /**
     * Returns a field resolver function.
     *
     * @return callable(mixed, array<string, mixed>, \Nuwave\Lighthouse\Support\Contracts\GraphQLContext, \Nuwave\Lighthouse\Execution\ResolveInfo): mixed
     */
    public function resolveField(FieldValue $fieldValue): callable
    {
        $fieldName = $fieldValue->getFieldName();

        return function ($root, array $args, \Nuwave\Lighthouse\Support\Contracts\GraphQLContext $context, \Nuwave\Lighthouse\Execution\ResolveInfo $resolveInfo) use ($fieldName) {
            $item = json_decode($root->$fieldName);
            if (!$this->directiveArgValue('hasId', false)) {
                $item->id = $root->id;
            }
            return $item;
        };
    }
}
