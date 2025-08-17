<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;

final class ResetPasswordException extends HttpException
{
    protected $status = JsonResponse::HTTP_BAD_REQUEST;

    protected $errorCode = 'reset_password';
}
