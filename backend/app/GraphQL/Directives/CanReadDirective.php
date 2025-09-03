<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use App\Exceptions\OperationNotAllowedException;
use GraphQL\Language\AST\NonNullTypeNode;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\UnauthorizedException;
use Nuwave\Lighthouse\Exceptions\DefinitionException;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Support\Contracts\FieldMiddleware;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

final class CanReadDirective extends BaseDirective implements FieldMiddleware
{
    public static function definition(): string
    {
        // Note: We declare a small enum for operator to keep the schema self-documenting.
        return /** @lang GraphQL */ <<<'GRAPHQL'
"""
Checks field visibility using a combination of policy `ability` and/or user `roles`.

Rules:
- You must provide at least one of: `ability` or `roles`.
- If `ability` is provided, we call `ModelPolicy::{ability}($user, $model)`.
  - If `ability` is omitted, it is ignored.
  - If the given policy method does not exist, the ability check is treated as **DENY** (secure default).
- If `roles` are provided, the current user must match them according to `operator`:
  - user must have **any** role
- The final decision is combined with `operator` across (ability, roles). Default is `AND`.

When access is denied, the field resolves to `null`. If the field is Non-nullable, throws an UnauthorizedException instead of returning null.
"""
directive @canRead(
  ability: String
  roles: [String!]
  operator: CanSeeFieldOperator = AND
) on FIELD_DEFINITION

"""
How to combine checks when both `ability` and `roles` are provided.
"""
enum CanSeeFieldOperator {
  AND
  OR
}
GRAPHQL;
    }

    public function handleField(FieldValue $fieldValue): void
    {
        $this->assertValidArgs();
        $isNullableField = ! ($fieldValue->getField()->type instanceof NonNullTypeNode);


        $fieldValue->wrapResolver(fn(callable $resolver) => function (mixed $root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo) use ($resolver, $isNullableField) {
            /** @var \App\Models\User|null $user  */
            $user = $context->user();

            // If no user or not resolving on an object (model), hide
            if (! $user || ! is_object($root)) {
                return $this->nullOrException($isNullableField);
            }

            $operator = strtoupper((string) ($this->directiveArgValue('operator') ?? 'AND'));
            $roles    = $this->directiveArgValue('roles') ?? [];
            $ability  = $this->directiveArgValue('ability');

            // —— Ability check ——
            $abilityResult = null; // null => not applicable (no ability provided)
            if ($ability) {
                $abilityResult = $user->can($ability, $root);
            }

            // —— Roles check ——
            $rolesResult = null; // null => not applicable (no roles provided)
            if (is_array($roles) && count($roles) > 0) {
                $rolesResult = in_array($user->role->key, $roles, true);
            }

            // —— Combine results ——
            // We only combine the checks that are applicable (non-null).
            $applicable = array_values(array_filter([$abilityResult, $rolesResult], static fn($v) => $v !== null));

            // If only one was applicable, it alone decides. If both, combine with operator.
            $granted = false;
            if (count($applicable) === 1) {
                $granted = (bool) $applicable[0];
            } elseif (count($applicable) === 2) {
                if ($operator === 'OR') {
                    $granted = ($applicable[0] || $applicable[1]);
                } else { // AND
                    $granted = ($applicable[0] && $applicable[1]);
                }
            } else {
                // Should not happen due to assertValidArgs(), but keep a safe default
                $granted = false;
            }

            if (! $granted) {
                return $this->nullOrException($isNullableField);
            }

            return $resolver($root, $args, $context, $resolveInfo);
        });
    }

    protected function nullOrException(bool $isNullableField): null
    {
        if (!$isNullableField) {
            throw new UnauthorizedException("You don't have the necessary permissions to view this field.");
        }
        return null;
    }

    protected function assertValidArgs(): void
    {
        $ability = $this->directiveArgValue('ability');
        $roles   = $this->directiveArgValue('roles');

        if ((!$ability || $ability === '') && (empty($roles) || !is_array($roles))) {
            throw new DefinitionException(
                '@canRead requires at least one of `ability` or `roles` to be provided.',
            );
        }

        $op = strtoupper((string) ($this->directiveArgValue('operator') ?? 'AND'));
        if (! in_array($op, ['AND', 'OR'], true)) {
            throw new DefinitionException(
                '@canRead `operator` must be one of AND | OR.',
            );
        }
    }
}
