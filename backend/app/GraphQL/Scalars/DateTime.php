<?php

namespace App\GraphQL\Scalars;

use DateTime as GlobalDateTime;
use GraphQL\Type\Definition\ScalarType;
use Nuwave\Lighthouse\Schema\Types\Scalars\DateTimeTz;
use Illuminate\Support\Carbon;
use GraphQL\Error\Error;

/**
 * Read more about scalars here https://webonyx.github.io/graphql-php/type-definitions/scalars
 */
final class DateTime extends DateTimeTz
{
    protected $formats = [
        'Y-m-d H:i:sP',
        Carbon::ATOM,
        'Y-m-d\\TH:i:s.v\\Z',
    ];

    protected function format(Carbon $carbon): string
    {
        return $carbon->format(Carbon::ATOM);
    }

    protected function tryParsingDate(mixed $value, string $exceptionClass): Carbon
    {
        if ($value instanceof GlobalDateTime) {
            return Carbon::instance($value);
        }

        return parent::tryParsingDate($value, $exceptionClass);
    }

    protected function parse($value): Carbon
    {
        $result = null;

        if (is_numeric($value)) {
            return Carbon::createFromTimestampMs($value);
        }

        if ($value instanceof Carbon) {
            return $value;
        }

        foreach ($this->formats as $format) {
            try {
                $result = Carbon::createFromFormat($format, $value);
            } catch (\Throwable $e) {
                continue;
            }
        }
        if (!$result) {
            throw new Error('Unsupported date time format');
        }
        return $result;
    }

}
