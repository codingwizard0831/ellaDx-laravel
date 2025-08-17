<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;

final class AuthenticationException extends HttpException
{
    protected $status = 401;

    protected $errorCode = 'unauthenticated';

    protected $message = 'You are not authenticated for this request.';
}
