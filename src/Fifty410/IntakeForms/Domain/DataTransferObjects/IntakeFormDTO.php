<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects;

use Illuminate\Support\Collection;

final readonly class IntakeFormDTO
{
    public function __construct(
        public PersonalInfoDTO $personalInfo,
        public ShippingAddressDTO $shippingAddress,
        public LabsFormConfigDTO $formDetails,
        /** @var Collection<int, IntakeQuestionDTO> */
        public Collection $questions,
    ) {
    }
}
