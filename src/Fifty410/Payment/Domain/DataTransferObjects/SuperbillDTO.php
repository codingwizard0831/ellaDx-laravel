<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final readonly class SuperbillDTO
{
    public function __construct(
        public string $id,
        public int $priceInCents,
        public string $status,
        public Carbon $updatedAt,
        public string $dietitianId,
        public PatientDTO $patient,
    ) {
    }
}
