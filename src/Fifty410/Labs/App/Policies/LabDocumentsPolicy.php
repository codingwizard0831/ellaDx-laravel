<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Policies;

use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class LabDocumentsPolicy
{
    public const VIEW = 'view';

    public function view(Patient $loggedInPatient, Lab $lab): bool
    {
        return $this->throwAsNotFound(
            $lab->patient_id == $loggedInPatient->id,
        );
    }

    private function throwAsNotFound(bool $isAllowed): true
    {
        return $isAllowed ? true : throw new NotFoundHttpException();
    }
}
