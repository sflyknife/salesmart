<?php

namespace App\GraphQL\Scalars;

use GraphQL\Error\Error;
use GraphQL\Language\AST\IntValueNode;
use GraphQL\Type\Definition\ScalarType;
use DateTime;

use Illuminate\Support\Carbon;

class Timestamp extends ScalarType
{
    /**
     * Serialize an internal value, ensuring it is a valid date string.
     *
     * @param Carbon|string|int|DateTime  $value
     */
    public function serialize($value): int
    {
        if ($value instanceof Carbon) {
            return $value->valueOf();
        }

        if ($value instanceof DateTime) {
            return $value->getTimestamp() * 1000 + intval($value->format('v'));
        }

        if (is_int($value)) {
            return $value;
        }

        return Carbon::parse($value)->valueOf();
    }

    /**
     * Parse a externally provided variable value into a Carbon instance.
     *
     * @param  string  $value
     */
    public function parseValue($value): Carbon
    {
        if (!is_numeric($value)) {
            throw new Error('Only timestamp is accepted');
        }

        return Carbon::createFromTimestampMs($value);
    }

    /**
     * Parse a literal provided as part of a GraphQL query string into a Carbon instance.
     *
     * @param  \GraphQL\Language\AST\Node  $valueNode
     * @param  array<string, mixed>|null  $variables
     *
     * @throws \GraphQL\Error\Error
     */
    public function parseLiteral($valueNode, ?array $variables = null): Carbon
    {
        if ($valueNode instanceof IntValueNode) {
            return Carbon::createFromTimestampMs($valueNode);
        }
        throw new Error('Only timestamp is accepted');
    }
}
