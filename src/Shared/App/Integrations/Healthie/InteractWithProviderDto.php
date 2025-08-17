<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

/**
 * @phpstan-import-type HealthieProvider from EHRProviderService
 */
trait InteractWithProviderDto
{
    use InteractWithPatientDto;

    public function providerFields(): array
    {
        return [
            'id',
            'email',
            'first_name',
            'last_name',
            'phone_number',
            'npi',
            (new Query('location'))
                ->setSelectionSet($this->locationFields()),
        ];
    }

    /** @param  HealthieProvider  $data */
    protected function toProviderDto(array $data): ProviderDTO
    {
        return new ProviderDTO(
            id: $data['id'],
            email: $data['email'],
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            phoneNumber: $data['phone_number'] ?? '',
            npi: $data['npi'] ?? '',
            address: $this->toAddressDTO($data['location']),
        );
    }
}
