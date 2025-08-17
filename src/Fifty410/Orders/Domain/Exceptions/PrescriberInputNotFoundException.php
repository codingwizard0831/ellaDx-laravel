<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class PrescriberInputNotFoundException extends HttpException
{
    protected $errorCode = 'prescriber_input_not_found';

    protected $status = Response::HTTP_NOT_FOUND;

    protected $message = 'Prescriber input not found in the form answer group.';
}
