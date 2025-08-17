<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Actions;

use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\PersonalInfoDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\ShippingAddressDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateOrderDTO;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateUserDTO;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionPatientAddressDTO;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionPatientDetailsDTO;
use Lightit\Shared\App\Integrations\Junction\Enums\JunctionCollectionMethods;
use Lightit\Shared\App\Integrations\Junction\JunctionService;

final readonly class MakeJunctionOrderForPatientAction
{
    public function __construct(
        private JunctionService $junctionService,
    ) {
    }

    public function execute(
        PersonalInfoDTO $personalInfo,
        ShippingAddressDTO $shippingAddress,
        Patient $patient,
        string $labExternalId,
    ): string {
        if (! $patient->junction_id) {
            $junctionPatientId = $this->junctionService->createUser(
                new JunctionCreateUserDTO(clientUserId: (string) $patient->id),
            );
            $patient->update(['junction_id' => $junctionPatientId]);
        }
        /** @var string */
        $patientJunctionId = $patient->junction_id;

        return $this->junctionService->createOrder(
            new JunctionCreateOrderDTO(
                userId: $patientJunctionId,
                patientDetails: new JunctionPatientDetailsDTO(
                    firstName: $personalInfo->firstName,
                    lastName: $personalInfo->lastName,
                    email: $personalInfo->email,
                    phoneNumber: $personalInfo->phoneNumber,
                    gender: $personalInfo->gender,
                    dob: $personalInfo->dob->toDateString(),
                ),
                patientAddress: new JunctionPatientAddressDTO(
                    firstLine: $shippingAddress->street,
                    secondLine: $shippingAddress->apt,
                    zipCode: $shippingAddress->zipCode,
                    city: $shippingAddress->city,
                    state: $shippingAddress->state,
                ),
                labTestIds: [$labExternalId],
                collectionMethod: JunctionCollectionMethods::WalkIn,
            ),
        );
    }
}
