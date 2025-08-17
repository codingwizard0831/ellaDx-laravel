<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Middlewares;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Authentication\Domain\Exceptions\AuthenticationException;

class VerifySvixWebhookMiddleware
{
    private const SIGNATURE_VERSION_PREFIX = 'v1,';

    public function handle(Request $request, Closure $next): mixed
    {
        $secret = Config::string('services.junction.webhook.signing_secret');
        $svixId = $request->header('svix-id');
        $svixTimestamp = $request->header('svix-timestamp');
        $svixSignature = $request->header('svix-signature');

        if (! $svixId || ! $svixTimestamp || ! $svixSignature) {
            throw new AuthenticationException(
                'Missing Svix headers: svix-id, svix-timestamp, or svix-signature.',
            );
        }

        $payload = $request->getContent();
        $signedPayload = "{$svixId}.{$svixTimestamp}.{$payload}";

        if (str_starts_with($secret, 'whsec_')) {
            $secret = substr($secret, 6);
        }

        $decodedSecret = base64_decode($secret);
        $computedSignature = base64_encode(hash_hmac('sha256', $signedPayload, $decodedSecret, true));

        $valid = false;

        if (str_starts_with($svixSignature, self::SIGNATURE_VERSION_PREFIX)) {
            $receivedSignature = substr($svixSignature, strlen(self::SIGNATURE_VERSION_PREFIX));

            if (hash_equals($receivedSignature, $computedSignature)) {
                $valid = true;
            }
        }

        if (! $valid) {
            throw new AuthenticationException('Invalid Svix signature.');
        }

        return $next($request);
    }
}
