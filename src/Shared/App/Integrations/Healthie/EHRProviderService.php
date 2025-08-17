<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Tasks\Domain\Contracts\ProviderServiceInterface;
use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

/**
 *  @phpstan-import-type HealthieLocation from EHRPatientService
 *
 *  @phpstan-type HealthieProvider array{id: string, first_name: string, last_name: string, email: string, phone_number: string|null, location: HealthieLocation, npi: string|null}
 */
final class EHRProviderService implements ProviderServiceInterface
{
    use InteractWithProviderDto;

    public function __construct(
        private HealthieClient $client,
    ) {
    }

    /**
     * @return array<ProviderDTO>
     */
    public function listProviders(string|null $state = null): array
    {
        $offset = 0;

        $pageSize = Config::string('services.healthie.page_size');

        $allProviders = [];

        $baseArguments = array_filter([
            'licensed_in_state' => $state,
        ]);

        do {
            $queryArguments = [
                'offset' => $offset,
                'page_size' => (int) $pageSize,
            ];

            $queryArguments += $baseArguments;

            $query = (new Query('organizationMembers'))
                ->setArguments($queryArguments)
                ->setSelectionSet($this->providerFields());


            /** @var array<HealthieProvider> $providers */
            $providers = $this->client->makeRequest($query)['organizationMembers'];

            /** @var array<HealthieProvider> $allProviders */
            $allProviders = array_merge($allProviders, $providers);

            $offset += (int) $pageSize;
        } while (count($providers) == $pageSize);

        return array_map(fn ($provider) => $this->toProviderDto($provider), $allProviders);
    }

    public function getProviderByNPI(string $npi): ProviderDTO|null
    {
        $query = (new Query('organizationMembers'))
            ->setArguments([
                'keywords' => $npi,
            ])
            ->setSelectionSet($this->providerFields());

        /** @var HealthieProvider[] $providers */
        $providers = $this->client->makeRequest($query)['organizationMembers'];

        $providerCollections = collect($providers);

        return $providerCollections->isNotEmpty() ?
            $this->toProviderDto(
                $providerCollections->where('npi', $npi)->firstOrFail(),
            ) :
            null;
    }
}
