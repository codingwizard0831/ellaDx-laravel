<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

final class CreateSuperbillDTO
{
    public function __construct(
        public int $priceInCents,
        public PatientDTO $patient,
        public ProviderDTO $provider,
    ) {
    }
}
