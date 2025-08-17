<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class PatientNotFoundException extends HttpException
{
    protected $errorCode = 'patient_not_found';

    protected $status = Response::HTTP_NOT_FOUND;

    protected $message = 'Patient not found.';
}
