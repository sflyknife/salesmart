<?php

namespace App\Exceptions;

use Exception;
use GraphQL\Error\ClientAware;
use GraphQL\Error\ProvidesExtensions;

class FieldException extends Exception implements ClientAware, ProvidesExtensions
{
    public function __construct(string $message, protected array $fields = [])
    {
        parent::__construct($message);
    }

    public function isClientSafe(): bool
    {
        return true;
    }

    /**
     * Data to include within the "extensions" key of the formatted error.
     *
     * @return array<string, mixed>
     */
    public function getExtensions(): array
    {
        $extensions = [
        ];
        if (!empty($this->fields)) {
            $extensions['fields'] = $this->fields;
        }
        return $extensions;
    }

    public function addErrorField(string $field, string $message)
    {
        $this->fields[$field] = $message;
        return $this;
    }
}
