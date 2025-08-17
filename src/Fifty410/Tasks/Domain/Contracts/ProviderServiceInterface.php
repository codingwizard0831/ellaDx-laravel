<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Tasks\Domain\Contracts;

use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

interface ProviderServiceInterface
{
    /**
     * @return array<ProviderDTO>
     */
    public function listProviders(string|null $state = null): array;

    public function getProviderByNPI(string $npi): ProviderDTO|null;
}
