<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class NoPlansForMedicationException extends HttpException
{
    protected $errorCode = 'no_prices_for_medication_error';

    protected $status = Response::HTTP_NOT_FOUND;

    protected $message = 'No prices found for the given medication.';
}
