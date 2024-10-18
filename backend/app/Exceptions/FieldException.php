<?php

namespace App\Exceptions;

use Exception;
use GraphQL\Error\ClientAware;
use GraphQL\Error\ProvidesExtensions;

/**
 * Class FieldException used to throw an exception with field errors. Clients can use this exception to display field errors.
 * @package App\Exceptions
 */
class FieldException extends Exception implements ClientAware, ProvidesExtensions
{
    /**
     * Create a new class instance.
     * @param string $message The exception message.
     * @param array $fields The fields with errors.
     */
    public function __construct(string $message, protected array $fields = [])
    {
        parent::__construct($message);
    }

    /**
     * @inheritDoc
     */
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

    /**
     * Add an error field.
     * @param string $field The field name.
     * @param string $message The error message.
     * @return FieldException The current instance.
     */
    public function addErrorField(string $field, string $message)
    {
        $this->fields[$field] = $message;
        return $this;
    }
}
