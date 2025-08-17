<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Illuminate\Contracts\Events\Dispatcher;
use Lightit\Fifty410\Authentication\Domain\Actions\SendChangePasswordEmailAction;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Fifty410\Patients\Domain\Events\PatientCreatedEvent;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class InviteToPortalAction
{
    public function __construct(
        private Dispatcher $dispatcher,
        private SendChangePasswordEmailAction $sendChangePasswordEmailAction,
    ) {
    }

    public function execute(PatientDTO $patientDTO): void
    {
        Patient::create([
            'ehr_id' => $patientDTO->id,
            'email' => $patientDTO->email,
        ]);
        $this->dispatcher->dispatch(new PatientCreatedEvent($patientDTO->id));
        $this->sendChangePasswordEmailAction->execute($patientDTO->email);
    }
}
