<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Middlewares;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

final class FormsortTokenMiddleware
{
    /**
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (
            ! $request->hasHeader('X-Formsort-Signature')
            || $this->hmacSign($request->getContent()) !== $request->header('X-Formsort-Signature')
        ) {
            throw new AuthenticationException('Formsort auth token missing or wrong.');
        }

        return $next($request);
    }

    private function hmacSign(string $originalRequestBuffer): string
    {
        $signingKey = Config::string('formsort.token');

        $key = mb_convert_encoding($signingKey, 'UTF-8', 'ISO-8859-1'); // Convert the signing key to binary

        // Generate the HMAC-SHA256 signature
        $hmac = hash_hmac('sha256', $originalRequestBuffer, $key, true);

        // Encode the HMAC in base64
        $base64Hmac = base64_encode($hmac);

        // Replace characters as documentation says
        return str_replace(['+', '/', '='], ['-', '_', ''], $base64Hmac);
    }
}
