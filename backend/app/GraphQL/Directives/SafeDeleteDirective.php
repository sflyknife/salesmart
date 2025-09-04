<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use Illuminate\Database\Eloquent\Model;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;
use App\Exceptions\OperationNotAllowedException;
use Illuminate\Support\Facades\Auth;

final class SafeDeleteDirective extends BaseDirective implements FieldResolver
{
    private const DEFAULT_MODEL_NAMESPACE = 'App\\Models\\';

    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
directive @safeDelete(
    model: String!,
    primaryKey: String = "id"
) on FIELD_DEFINITION
GRAPHQL;
    }

    /**
     * Returns a field resolver function.
     *
     * @return callable(mixed, array<string, mixed>, \Nuwave\Lighthouse\Support\Contracts\GraphQLContext, \Nuwave\Lighthouse\Execution\ResolveInfo): mixed
     */
    public function resolveField(FieldValue $fieldValue): callable
    {
        $modelClass = $this->normalizeModelClass($this->directiveArgValue('model'));

        if (!class_exists($modelClass) || !is_subclass_of($modelClass, Model::class)) {
            throw new \InvalidArgumentException("The provided model class '{$modelClass}' is invalid.");
        }
        return function ($root, array $args) use ($modelClass): bool {
            $primaryKey = $this->directiveArgValue('primaryKey', 'id'); // Default to 'id'

            if (!isset($args[$primaryKey])) {
                throw new \InvalidArgumentException("The primary key '{$primaryKey}' is missing in the arguments.");
            }

            $modelId = $args[$primaryKey];
            $model   = $modelClass::findOrFail($modelId);

            $user = Auth::user();
            if ($user->cannot('delete', $model)) {
                throw new OperationNotAllowedException('You are not permitted to delete this resource.');
            }

            $usesSoftDeletes = in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($modelClass));

            if ($usesSoftDeletes && $user->can('forceDelete', $model)) {
                try {
                    $model->forceDelete();
                } catch (\Exception $e) {
                    $model->delete(); // Use soft delete as fallback
                }
            } else {
                $model->delete(); // Use soft delete or regular delete
            }

            return true;
        };
    }

    /**
     * Normalize the model class by prepending the default namespace if necessary.
     *
     * @param string $model
     * @return string
     */
    private function normalizeModelClass(string $model): string
    {
        if (!str_contains($model, '\\')) {
            return self::DEFAULT_MODEL_NAMESPACE . $model;
        }

        return $model;
    }
}
