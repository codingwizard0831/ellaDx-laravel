<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;

final class PatientAlreadyHasPurchaseInProgressException extends HttpException
{
    protected $status = JsonResponse::HTTP_TOO_MANY_REQUESTS;

    protected $errorCode = 'already_purchase_in_progress';
}
