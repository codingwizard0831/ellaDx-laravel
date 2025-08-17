<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\LoginDto;

final class LoginRequest extends FormRequest
{
    public const EMAIL = 'email';

    public const PASSWORD = 'password';

    public function rules(): array
    {
        return [
            self::EMAIL => ['required', 'email:rfc,dns', ],
            self::PASSWORD => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            self::EMAIL . '.email' => 'Please enter a valid email address',
        ];
    }

    public function toDto(): LoginDto
    {
        return new LoginDto(
            email: $this->string(self::EMAIL)->toString(),
            password: $this->string(self::PASSWORD)->toString(),
        );
    }
}
