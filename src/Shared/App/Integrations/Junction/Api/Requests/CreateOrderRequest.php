<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Api\Requests;

use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateOrderDTO;
use Lightit\Shared\App\Integrations\Junction\JunctionService;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * @phpstan-import-type CreateOrderResponse from JunctionService
 */
final class CreateOrderRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        public JunctionCreateOrderDTO $order,
    ) {
    }

    public function defaultBody(): array
    {
        return [
            'user_id' => $this->order->userId,
            'patient_details' => [
                'first_name' => $this->order->patientDetails->firstName,
                'last_name' => $this->order->patientDetails->lastName,
                'dob' => $this->order->patientDetails->dob,
                'gender' => $this->order->patientDetails->gender,
                'phone_number' => $this->order->patientDetails->phoneNumber,
                'email' => $this->order->patientDetails->email,
            ],
            'patient_address' => [
                'first_line' => $this->order->patientAddress->firstLine,
                'city' => $this->order->patientAddress->city,
                'state' => $this->order->patientAddress->state,
                'zip' => $this->order->patientAddress->zipCode,
                'country' => $this->order->patientAddress->country,
                'second_line' => $this->order->patientAddress->secondLine,
            ],
            'order_set' => [
                'lab_test_ids' => $this->order->labTestIds,
            ],
            'collection_method' => $this->order->collectionMethod,
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/order';
    }

    public function createDtoFromResponse(Response $response): string
    {
        /** @var CreateOrderResponse $responseData */
        $responseData = $response->json();

        return $responseData['order']['id'];
    }
}
