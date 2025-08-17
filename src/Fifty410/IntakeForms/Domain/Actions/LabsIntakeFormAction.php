<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Actions;

use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\IntakeFormDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\LabsFormConfigDTO;
use Lightit\Fifty410\IntakeForms\Domain\Exceptions\PatientAlreadyHasPurchaseInProgressException;
use Lightit\Fifty410\Labs\Domain\Enums\LabStatus;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Fifty410\Products\Domain\Models\Product;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\CreatePaymentIntentDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentIntentDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentRequiresActionDTO;
use Lightit\Shared\App\Integrations\Stripe\StripePaymentService;

/**
 * @phpstan-type LabsIntakePaymentMetadata array{
 *   type: string,
 *   lab_name: string,
 *   submitter_first_name: string,
 *   submitter_last_name: string,
 *   submitter_dob: string,
 *   submitter_phone: string,
 *   submitter_gender: string,
 *   submitter_email: string,
 *   shipping_street: string,
 *   shipping_apt: string|null,
 *   shipping_zip: string,
 *   shipping_city: string,
 *   shipping_state: string,
 * }
 */
final readonly class LabsIntakeFormAction
{
    public function __construct(private StripePaymentService $stripeService)
    {
    }

    public function execute(IntakeFormDTO $formData): PaymentIntentDTO|PaymentRequiresActionDTO
    {
        /** @var LabsFormConfigDTO */
        $formDetails = $formData->formDetails;

        $labProduct = Product::whereHas(
            'productType',
            fn ($query) => $query->where('category', $formDetails->productType)
        )->firstOrFail();

        $patient = Patient::whereEmail($formData->personalInfo->email)->first();
        if ($patient) {
            $patientHasPendingLab = Lab::wherePatientId($patient->id)
                ->where('product_id', $labProduct->id)
                ->whereIn('status', [LabStatus::Received, LabStatus::InProgress])
                ->exists();
            if ($patientHasPendingLab) {
                throw new PatientAlreadyHasPurchaseInProgressException(message: 'You already have a Lab In Progress');
            }
        }

        return $this->stripeService->createAndConfirmPaymentIntent(new CreatePaymentIntentDTO(
            confirmationTokenId: $formDetails->stripeConfirmationTokenId,
            amountInCents: $labProduct->price_in_cents,
            description: "Fifty410 - Lab {$labProduct->name}",
            metadata: $this->buildMetadata($formData, $labProduct),
        ));
    }

    /** @return LabsIntakePaymentMetadata */
    private function buildMetadata(IntakeFormDTO $formData, Product $labProduct): array
    {
        $submitter = $formData->personalInfo;
        $shipping = $formData->shippingAddress;

        /** @var string */
        $dob = $submitter->dob->toISOString();

        return [
            'type' => 'Fifty410 Patient Portal Intake Submission',
            'lab_name' => $labProduct->name,
            'submitter_first_name' => $submitter->firstName,
            'submitter_last_name' => $submitter->lastName,
            'submitter_dob' => $dob,
            'submitter_phone' => $submitter->phoneNumber,
            'submitter_gender' => $submitter->gender,
            'submitter_email' => $submitter->email,
            'shipping_street' => $shipping->street,
            'shipping_apt' => $shipping->apt,
            'shipping_zip' => $shipping->zipCode,
            'shipping_city' => $shipping->city,
            'shipping_state' => $shipping->state,
        ];
    }
}
