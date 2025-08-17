<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class MedicationNotFoundException extends HttpException
{
    protected $errorCode = 'medication_not_found';

    protected $status = Response::HTTP_NOT_FOUND;

    protected $message = 'Medication not found.';
}
