<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Jobs;

use Illuminate\Support\Carbon;
use Lightit\Fifty410\IntakeForms\Domain\Actions\LabsIntakeFormAction;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\PersonalInfoDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\ShippingAddressDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentIntentDTO;
use Lightit\Shared\Domain\Actions\OrderLabAction;

/**
 * @phpstan-import-type LabsIntakePaymentMetadata from LabsIntakeFormAction
 */
final class ProcessPaymentSucceededJob extends ProcessStripeWebhookJob
{
    public function handle(OrderLabAction $orderLab): void
    {
        /** @var LabsIntakePaymentMetadata */
        $metadata = $this->webhookData->object->metadata;

        $orderLab->execute(
            labName: $metadata['lab_name'],
            submitter: new PersonalInfoDTO(
                firstName: $metadata['submitter_first_name'],
                lastName: $metadata['submitter_last_name'],
                dob: new Carbon($metadata['submitter_dob']),
                phoneNumber: $metadata['submitter_phone'],
                gender: $metadata['submitter_gender'],
                email: $metadata['submitter_email'],
            ),
            shippingAddress: new ShippingAddressDTO(
                street: $metadata['shipping_street'],
                apt: $metadata['shipping_apt'],
                zipCode: $metadata['shipping_zip'],
                city: $metadata['shipping_city'],
                state: $metadata['shipping_state'],
            ),
            successfulPayment: new PaymentIntentDTO(
                $this->webhookData->object->id,
                $this->webhookData->object->amountInCents,
            ),
        );
    }
}
