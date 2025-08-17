<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Stripe;

use Illuminate\Support\Facades\Config;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\CreatePaymentIntentDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentIntentDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentRequiresActionDTO;
use Lightit\Shared\App\Integrations\Stripe\Exceptions\PaymentFailedException;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

final readonly class StripePaymentService
{
    private StripeClient $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(Config::string('services.stripe.api.key'));
    }

    /**
     * @throws PaymentFailedException
     */
    public function createAndConfirmPaymentIntent(
        CreatePaymentIntentDTO $paymentData,
    ): PaymentIntentDTO|PaymentRequiresActionDTO {
        try {
            $paymentIntent = $this->stripeClient->paymentIntents->create([
                'confirm' => true,
                'amount' => $paymentData->amountInCents,
                'currency' => $paymentData->currency,
                'confirmation_token' => $paymentData->confirmationTokenId,
                'description' => $paymentData->description,
                'metadata' => $paymentData->metadata,
                'return_url' => Config::string('app.url'),
            ]);

            /** @var string */
            $clientSecret = $paymentIntent->client_secret;

            return match ($paymentIntent->status) {
                PaymentIntent::STATUS_SUCCEEDED => new PaymentIntentDTO(
                    id: $paymentIntent->id,
                    amountInCents: $paymentIntent->amount,
                ),
                PaymentIntent::STATUS_REQUIRES_ACTION => new PaymentRequiresActionDTO(
                    paymentIntentId: $paymentIntent->id,
                    clientSecret: $clientSecret,
                ),
                PaymentIntent::STATUS_REQUIRES_PAYMENT_METHOD => throw new PaymentFailedException(
                    'Payment method was declined. Please try a different card.',
                ),
                PaymentIntent::STATUS_REQUIRES_CONFIRMATION => throw new PaymentFailedException(
                    'Payment requires additional confirmation',
                ),
                PaymentIntent::STATUS_CANCELED => throw new PaymentFailedException(
                    'Payment was canceled',
                ),
                default => throw new PaymentFailedException(
                    "Payment failed with status: {$paymentIntent->status}",
                ),
            };
        } catch (ApiErrorException $e) {
            throw new PaymentFailedException(
                "Payment processing failed: {$e->getMessage()}",
                previous: $e,
            );
        }
    }
}
