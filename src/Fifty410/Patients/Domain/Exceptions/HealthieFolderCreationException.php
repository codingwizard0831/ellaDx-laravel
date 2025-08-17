<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class HealthieFolderCreationException extends HttpException
{
    protected $errorCode = 'ehr_folder_creation_failed';

    protected $status = Response::HTTP_INTERNAL_SERVER_ERROR;

    protected $message = 'EHR Folder creation failed.';
}
