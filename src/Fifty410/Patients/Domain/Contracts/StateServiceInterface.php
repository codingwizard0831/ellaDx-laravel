<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Contracts;

use Illuminate\Support\Collection;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\StateDTO;

interface StateServiceInterface
{
    /**
     * @return Collection<int, StateDTO>
     */
    public function listStates(): Collection;
}
