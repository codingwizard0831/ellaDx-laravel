<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Middlewares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Authentication\Domain\Exceptions\AuthenticationException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

final readonly class StripeWebhookSignatureMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (! ($sigHeader = $request->header('Stripe-Signature'))) {
            throw new AuthenticationException('Stripe webhook signature header missing.');
        }
        if (! ($endpointSecret = Config::string('services.stripe.webhook.secret'))) {
            throw new AuthenticationException('Stripe webhook endpoint secret not configured.');
        }


        try {
            Webhook::constructEvent($request->getContent(), $sigHeader, $endpointSecret);
        } catch (UnexpectedValueException $e) {
            throw new AuthenticationException('Invalid webhook payload: ' . $e->getMessage());
        } catch (SignatureVerificationException $e) {
            throw new AuthenticationException('Invalid webhook signature: ' . $e->getMessage());
        }

        return $next($request);
    }
}
