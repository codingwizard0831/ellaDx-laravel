<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\DataTransferObjects;

use Lightit\Shared\App\Integrations\Junction\Enums\JunctionCollectionMethods;

final readonly class JunctionCreateOrderDTO
{
    public function __construct(
        public string $userId,
        public JunctionPatientDetailsDTO $patientDetails,
        public JunctionPatientAddressDTO $patientAddress,
        public JunctionCollectionMethods $collectionMethod,
        /** @var array<int, string> $labTestIds */
        public array $labTestIds,
    ) {
    }
}
