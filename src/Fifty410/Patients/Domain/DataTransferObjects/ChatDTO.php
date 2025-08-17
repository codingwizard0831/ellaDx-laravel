<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\DataTransferObjects;

use Illuminate\Support\Carbon;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;

/**
 * @phpstan-import-type HealthieInvitee from EHRMessageService
 * @phpstan-import-type HealthieChat from EHRMessageService
 */
final readonly class ChatDTO
{
    public const OPEN = 'open';

    public const CLOSED = 'closed';

    public array $invitees;

    public string $status;

    /**
     * @param list<HealthieInvitee> $invitees
     */
    public function __construct(
        public string $id,
        public string $name,
        public string|null $lastMessageContent,
        public Carbon|null $closedDate,
        array $invitees,
        public string $ownerId,
        public bool $readOnly = false,
    ) {
        $this->invitees = array_map(fn ($inv) => [
            'id' => $inv['id'],
            'email' => $inv['email'],
            'name' => $inv['name'],
            'isPatient' => $inv['is_patient'],
        ], $invitees);
        $this->status = $closedDate ? self::CLOSED : self::OPEN;
    }
}
