<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final class PatientTransformer extends Transformer
{
    public function transform(PatientDTO $patient): array
    {
        return [
            'id' => $patient->id,
            'email' => $patient->email,
            'firstName' => $patient->firstName,
            'lastName' => $patient->lastName,
            'dateOfBirth' => $patient->dateOfBirth,
            'gender' => $patient->gender,
            'phoneNumber' => $patient->phoneNumber,
            'recordIdentifier' => $patient->recordIdentifier,
            'address' => ! is_null($patient->address) ? (new AddressTransformer())->transform($patient->address) : null,
        ];
    }
}
