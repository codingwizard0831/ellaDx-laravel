<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Config;

class HealthieClientException extends HttpException
{
    /**
     * An HTTP status code.
     *
     * @var int
     */
    protected $status = JsonResponse::HTTP_BAD_GATEWAY;

    /**
     * An error code.
     *
     * @var string|null
     */
    protected $errorCode = 'healthie_client';

    public function __construct(string|null $message = null)
    {
        if (! $message) {
            $supportPhoneNumber = Config::string('fifty410.support_phone_number');

            $message = "We encountered an issue while processing your request. Please try again later. If the problem persists, contact us at {$supportPhoneNumber} for assistance.";
        }

        parent::__construct($message);
    }
}
