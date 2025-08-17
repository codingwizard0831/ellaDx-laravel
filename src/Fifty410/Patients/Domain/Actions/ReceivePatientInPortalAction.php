<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Lightit\Fifty410\Authentication\Domain\Actions\SendChangePasswordEmailAction;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ReceivePatientDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class ReceivePatientInPortalAction
{
    public function __construct(
        private SendChangePasswordEmailAction $sendChangePasswordEmail,
    ) {
    }

    public function execute(ReceivePatientDTO $dto): Patient
    {
        $patient = Patient::whereEmail($dto->email)->first();
        if (! $patient) {
            $patient = Patient::create([
                'email' => $dto->email,
                'first_name' => $dto->firstName,
                'last_name' => $dto->lastName,
                'junction_id' => $dto->junctionId,
            ]);
            $this->sendChangePasswordEmail->execute($patient->email);
        }

        return $patient;
    }
}
