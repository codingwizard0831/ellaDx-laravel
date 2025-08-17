<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Illuminate\Support\Collection;
use Lightit\Fifty410\Patients\Domain\Contracts\StateServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\StateDTO;

final readonly class ListLicensedStatesAction
{
    public function __construct(private StateServiceInterface $stateService)
    {
    }

    /** @return Collection<int, StateDTO> */
    public function execute(): Collection
    {
        return $this->stateService->listStates();
    }
}
