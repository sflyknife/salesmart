<?php

namespace App\Exceptions;

/**
 * Class InvalidInputException used to throw an exception when the input is invalid.
 * @package App\Exceptions
 */

class InvalidInputException extends FieldException
{
    /** @var @string */
    protected $reason;

    public function __construct(string $message, string $reason, array $fields = [])
    {
        parent::__construct($message, $fields);
        $this->reason = $reason;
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
        $extensions = parent::getExtensions();

        $extensions['reason'] = $this->reason;
        return $extensions;
    }
}
