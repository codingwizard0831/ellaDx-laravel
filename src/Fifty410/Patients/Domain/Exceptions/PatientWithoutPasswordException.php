<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class PatientWithoutPasswordException extends HttpException
{
    protected $errorCode = 'patient_without_password';

    protected $status = Response::HTTP_UNAUTHORIZED;

    protected $message = 'Your account does not have a password set. We sent you a email to set a password.';
}
