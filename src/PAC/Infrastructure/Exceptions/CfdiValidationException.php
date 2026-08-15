<?php

namespace Src\PAC\Infrastructure\Exceptions;

use Exception;
use Throwable;

class CfdiValidationException extends Exception
{
    private array $errors;

    // The constructor can accept the array of objects
    public function __construct(array $errors, string $message = "A validation error occurred", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
