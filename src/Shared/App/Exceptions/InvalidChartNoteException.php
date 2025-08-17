<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;

class InvalidChartNoteException extends HttpException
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
    protected $errorCode = 'invalid_chart_note';
}
