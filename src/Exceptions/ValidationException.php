<?php

namespace MichoTech\WApi\Exceptions;

use GuzzleHttp\Exception\RequestException;

/**
 * Thrown when request validation fails (HTTP 422 with field errors).
 * Carries the field-level errors array from Laravel's validation response.
 */
class ValidationException extends MichoWapiException
{
    /**
     * @param  array<string, string[]>  $errors  Field-level validation errors
     */
    public function __construct(
        string $message,
        protected array $errors = [],
        int $code = 422,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Get the field-level validation errors.
     *
     * @return array<string, string[]>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Get errors for a specific field.
     *
     * @return string[]
     */
    public function errorsFor(string $field): array
    {
        return $this->errors[$field] ?? [];
    }
}
