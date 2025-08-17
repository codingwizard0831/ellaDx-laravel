<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Actions;

use Illuminate\Support\Facades\Password;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\ChangePasswordDto;
use Lightit\Fifty410\Authentication\Domain\Exceptions\ResetPasswordException;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class ChangePasswordAction
{
    /**
     * @throws ResetPasswordException
     */
    public function execute(ChangePasswordDto $data): void
    {
        $status = Password::reset(
            $data->toArray(),
            function (Patient $user, string $password) {
                $user->password = $password;
                $user->save();
            }
        );

        /** @var string $status */
        if ($status !== Password::PASSWORD_RESET) {
            throw new ResetPasswordException(__($status));
        }
    }
}
