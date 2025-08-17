<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Actions;

use Illuminate\Http\Client\Response;
use Lightit\Fifty410\Payment\Domain\Contracts\SuperbillServiceInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class DownloadPatientSuperbillAction
{
    public function __construct(
        private SuperbillServiceInterface $superbillService,
    ) {
    }

    public function execute(string $patientEhrId, string $superbillId): Response
    {
        if (! $this->superbillExistsForPatient($patientEhrId, $superbillId)) {
            throw new NotFoundHttpException();
        }

        return $this->superbillService->download($superbillId);
    }

    private function superbillExistsForPatient(
        string $loggedInPatientId,
        string $superbillId,
    ): bool {
        $superbill = $this->superbillService->getSuperbillById($superbillId);

        $loggedPatientOwnsSuperbill = $superbill?->patient->id === $loggedInPatientId;

        return $superbill && $loggedPatientOwnsSuperbill;
    }
}
