<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;

final class SendPasswordResetLinkException extends HttpException
{
    protected $status = JsonResponse::HTTP_BAD_REQUEST;

    protected $errorCode = 'send_password_reset_link';
}
