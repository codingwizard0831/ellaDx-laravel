<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class HealthiePatientNotFoundException extends HttpException
{
    protected $errorCode = 'ehr_patient_not_found';

    protected $status = Response::HTTP_UNAUTHORIZED;

    protected $message = 'EHR Patient not found.';
}
