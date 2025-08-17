<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;

final class InvalidCredentialsException extends HttpException
{
    protected $status = 401;

    protected $errorCode = 'invalid_credentials';

    protected $message = 'The email or password you entered doesn\'t match our records. Please try again or reset your password.';
}
