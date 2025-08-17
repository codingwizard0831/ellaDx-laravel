<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Illuminate\Support\Collection;
use Lightit\Fifty410\Patients\Domain\Contracts\StateServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\StateDTO;

/**
 * @phpstan-type HealthieState string
 */
final class EHRStateService implements StateServiceInterface
{
    public function __construct(
        protected HealthieClient $client,
    ) {
    }

    /**
     * @return Collection<int, StateDTO>
     */
    public function listStates(): Collection
    {
        $query = (new Query('organization'))
            ->setSelectionSet(['state_licenses']);

        /**
         * @phpstan-var array{organization: array{state_licenses: array<HealthieState>}} $response
         */
        $response = $this->client->makeRequest($query);

        /** @var array<HealthieState> $states */
        $states = $response['organization']['state_licenses'];

        return collect($states)->map(fn ($state) => $this->toStateDTO(['code' => $state]));
    }

    /**
     * @param array{code: string} $data
     */
    private function toStateDTO(array $data): StateDTO
    {
        return new StateDTO(
            code: (string) $data['code'],
        );
    }
}
