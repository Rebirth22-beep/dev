<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

/**
 * Raised by AuthService when login fails because the email is unknown,
 * the password is wrong, or the account is inactive. Use one generic
 * message for all three so an attacker cannot tell whether an email
 * exists in the system.
 */
final class InvalidCredentialsException extends BusinessException
{
    protected int $statusCode = Response::HTTP_UNAUTHORIZED;

    public static function default(): self
    {
        return new self('Invalid email or password.');
    }
}
