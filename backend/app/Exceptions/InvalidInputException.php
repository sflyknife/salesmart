<?php

namespace App\Exceptions;

use Exception;
use GraphQL\Error\ClientAware;
use GraphQL\Error\ProvidesExtensions;

final class InvalidInputException extends Exception implements ClientAware, ProvidesExtensions
{
    /** @var @string */
    protected $reason;
    protected $fields;

    public function __construct(string $message, string $reason, $fields = [])
    {
        parent::__construct($message);

        $this->reason = $reason;
        $this->fields = $fields;
    }

    /**
     * Returns true when exception message is safe to be displayed to a client.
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
        return [
            'reason' => $this->reason,
            'fields' => $this->fields,
        ];
    }

    public function addErrorField(string $field, string $message)
    {
        $this->fields[$field] = $message;
        return $this;
    }
}
