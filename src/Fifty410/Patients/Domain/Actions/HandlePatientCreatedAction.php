<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

final readonly class HandlePatientCreatedAction
{
    public function __construct(
        private StoreInternalPatientAction $createPatientAction,
    ) {
    }

    public function execute(string $patientId): void
    {
        $this->createPatientAction->execute($patientId);
    }
}
