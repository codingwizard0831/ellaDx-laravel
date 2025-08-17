<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SendPasswordResetLinkRequest extends FormRequest
{
    public const EMAIL = 'email';

    public function rules(): array
    {
        return [
            self::EMAIL => ['required', 'email:rfc,dns'],
        ];
    }
}
