<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;

class AnswerNotFoundException extends HttpException
{
    /**
     * The HTTP status code.
     *
     * @var int
     */
    protected $status = JsonResponse::HTTP_UNPROCESSABLE_ENTITY;

    /**
     * The error code.
     *
     * @var string
     */
    protected $errorCode = 'answer_not_found';
}
