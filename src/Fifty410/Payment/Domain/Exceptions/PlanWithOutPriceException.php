<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Symfony\Component\HttpFoundation\Response;

final class PlanWithOutPriceException extends HttpException
{
    protected $errorCode = 'plan_without_price';

    protected $status = Response::HTTP_INTERNAL_SERVER_ERROR;

    protected $message = 'Plan found but no price set.';
}
