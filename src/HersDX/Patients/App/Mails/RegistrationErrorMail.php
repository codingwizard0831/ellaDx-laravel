<?php

declare(strict_types=1);

namespace Lightit\HersDX\Patients\App\Mails;

use Illuminate\Mail\Mailable;

final class RegistrationErrorMail extends Mailable
{
    public function build(): RegistrationErrorMail
    {
        return $this
            ->subject('HersDX Registration')
            ->markdown('emails.registration-error', [
                'title' => 'Hi there!',
            ]);
    }
}
