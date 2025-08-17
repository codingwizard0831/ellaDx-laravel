<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Lightit\Fifty410\IntakeForms\App\Traits\HasPersonalInfo;
use Lightit\Fifty410\IntakeForms\App\Traits\HasShippingAddress;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\IntakeFormDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\IntakeQuestionDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\LabsFormConfigDTO;

final class LabsIntakeFormRequest extends FormRequest
{
    use HasPersonalInfo;
    use HasShippingAddress;

    private const NOT_SUPPORTED_STATES = ['NJ', 'NY', 'RI'];

    protected const PRODUCT_TYPE = 'product_type';

    protected const STRIPE_CONFIRMATION_TOKEN_ID = 'stripe_confirmation_token_id';

    protected const CONSENT = 'consent';

    public function rules(): array
    {
        return [
            ...$this->personalInfoRules(),
            ...$this->shippingAddressRules(),
            self::STATE => ['required', 'string', Rule::notIn(self::NOT_SUPPORTED_STATES)],

            self::PRODUCT_TYPE => ['required', 'string'],
            self::STRIPE_CONFIRMATION_TOKEN_ID => ['required', 'string', 'starts_with:ctoken_'],
            self::CONSENT => ['required', 'accepted'],
        ];
    }

    public function toDto(): IntakeFormDTO
    {
        /** @var Collection<int, IntakeQuestionDTO> */
        $questions = collect([]);

        return new IntakeFormDTO(
            personalInfo: $this->toPersonalInfoDto(),
            shippingAddress: $this->toShippingAddressDto(),
            formDetails: new LabsFormConfigDTO(
                productType: $this->string(self::PRODUCT_TYPE)->toString(),
                stripeConfirmationTokenId: $this->string(self::STRIPE_CONFIRMATION_TOKEN_ID)->toString(),
            ),
            questions: $questions,
        );
    }
}
