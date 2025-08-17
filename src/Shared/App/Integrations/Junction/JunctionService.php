<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction;

use JsonException;
use Lightit\Shared\App\Exceptions\JunctionRequestException;
use Lightit\Shared\App\Integrations\Junction\Api\JunctionApiConnector;
use Lightit\Shared\App\Integrations\Junction\Api\Requests\CreateOrderRequest;
use Lightit\Shared\App\Integrations\Junction\Api\Requests\CreateUserRequest;
use Lightit\Shared\App\Integrations\Junction\Api\Requests\GetRequisitionPDFRequest;
use Lightit\Shared\App\Integrations\Junction\Api\Requests\GetResultsPDFRequest;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateOrderDTO;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateUserDTO;
use Lightit\Shared\App\Integrations\Junction\Enums\JunctionVersionEnum;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;

/**
 * @phpstan-type JunctionCreateUserSuccessResponse array{
 *   client_user_id: string,
 *   user_id: string
 * }
 * @phpstan-type JunctionCreateUserErrorDetail array{
 *   created_on: string,
 *   error_message: string,
 *   error_type: string,
 *   user_id: string
 * }
 * @phpstan-type JunctionCreateUserErrorResponse array{
 *   detail: JunctionCreateUserErrorDetail
 * }
 * @phpstan-type JunctionCreateUserResponse JunctionCreateUserSuccessResponse|JunctionCreateUserErrorResponse
 * @phpstan-type Order array{
 *   id: string
 * }
 * @phpstan-type CreateOrderResponse array{
 *   order: Order,
 *   status: string,
 *   message: string
 * }
 */
final readonly class JunctionService
{
    public function __construct(
        private JunctionApiConnector $connector,
    ) {
    }

    /**
     * @throws FatalRequestException
     * @throws RequestException
     * @throws JsonException
     */
    public function createUser(JunctionCreateUserDTO $user): string
    {
        /** @var string $userId */
        $userId = $this->connector->withVersion(JunctionVersionEnum::V2)->send(
            new CreateUserRequest($user),
        )->dtoOrFail();

        return $userId;
    }

    /**
     * @throws FatalRequestException
     * @throws RequestException
     * @throws JsonException
     */
    public function createOrder(JunctionCreateOrderDTO $createOrderDTO): string
    {
        /** @var string $orderId */
        $orderId = $this->connector->withVersion(JunctionVersionEnum::V3)->send(
            new CreateOrderRequest($createOrderDTO),
        )->dtoOrFail();

        return $orderId;
    }

    public function getRequisitionPDF(string $orderId): string
    {
        $response = $this->connector
            ->withVersion(JunctionVersionEnum::V3)
            ->send(new GetRequisitionPDFRequest($orderId));


        if ($response->failed()) {
            $detail = $response->json('detail');

            throw new JunctionRequestException(
                detail: is_string($detail)
                ? $detail
                : (json_encode($detail) ?: 'An error occurred while fetching the requisition PDF.'),
            );
        }

        return $response->body();
    }

    public function getResultsPDF(string $orderId): string
    {
        $response = $this->connector
            ->withVersion(JunctionVersionEnum::V3)
            ->send(new GetResultsPDFRequest($orderId));

        if ($response->failed()) {
            $detail = $response->json('detail');

            throw new JunctionRequestException(
                detail: is_string($detail)
                ? $detail
                : (json_encode($detail) ?: 'An error occurred while fetching the requisition PDF.'),
            );
        }

        return $response->body();
    }
}
