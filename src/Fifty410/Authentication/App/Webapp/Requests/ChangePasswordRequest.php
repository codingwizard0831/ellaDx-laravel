<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rules\Password;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\ChangePasswordDto;

final class ChangePasswordRequest extends FormRequest
{
    public const EMAIL = 'email';

    public const TOKEN = 'token';

    public const PASSWORD = 'password';

    private const PASSWORD_CONFIRMATION = 'passwordConfirmation';

    public function rules(): array
    {
        return [
            self::EMAIL => ['required'],
            self::TOKEN => ['required', 'string'],
            self::PASSWORD => [
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
            self::PASSWORD_CONFIRMATION => ['required', 'same:' . self::PASSWORD],
        ];
    }

    public function messages(): array
    {
        return [
            self::PASSWORD_CONFIRMATION . '.required' => 'The password confirmation must be provided.',
            self::PASSWORD_CONFIRMATION . '.same' => 'The password field confirmation does not match.',
        ];
    }

    public function toDto(): ChangePasswordDto
    {
        return new ChangePasswordDto(
            email: Crypt::decryptString($this->string(self::EMAIL)->toString()),
            token: $this->string(self::TOKEN)->toString(),
            password: $this->string(self::PASSWORD)->toString(),
        );
    }
}
