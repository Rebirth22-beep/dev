<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Base class for business-rule violations that should surface to the API
 * client as a clean, user-readable message instead of a 500 error.
 *
 * Default status is 422 Unprocessable Entity. Subclasses override to use
 * 409 Conflict for state-machine errors (already posted, fiscal year
 * closed) or 403 Forbidden for permission-style failures.
 */
class BusinessException extends Exception
{
    /** HTTP status code returned to the client. */
    protected int $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY;

    /** @var array<string,array<int,string>> */
    protected array $errors = [];

    /**
     * @param  array<string,array<int,string>>  $errors
     */
    public function __construct(string $message, array $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->errors = $errors;
    }

    public function statusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string,array<int,string>>
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
