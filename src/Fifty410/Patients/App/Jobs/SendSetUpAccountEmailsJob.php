<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Lightit\Fifty410\Patients\Domain\Actions\InviteToPortalAction;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

final class SendSetUpAccountEmailsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        protected PatientDTO $patientDTO,
    ) {
    }

    public function handle(
        InviteToPortalAction $inviteToPortalAction,
    ): void {
        $inviteToPortalAction->execute($this->patientDTO);
    }
}
