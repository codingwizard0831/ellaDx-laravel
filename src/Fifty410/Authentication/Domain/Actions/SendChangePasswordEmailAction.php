<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Actions;

use Illuminate\Support\Facades\Password;
use Lightit\Fifty410\Authentication\Domain\Exceptions\SendPasswordResetLinkException;

final class SendChangePasswordEmailAction
{
    /**
     * @throws SendPasswordResetLinkException
     */
    public function execute(string $email): void
    {
        $status = Password::sendResetLink([
            'email' => $email,
        ]);

        if ($status !== Password::RESET_LINK_SENT) {
            throw new SendPasswordResetLinkException(__($status));
        }
    }
}
