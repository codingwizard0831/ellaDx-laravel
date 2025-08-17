<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Policies;

use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class ChatPolicy
{
    public const VIEW = 'view';

    public const SEND_MESSAGE = 'sendMessage';

    public function __construct(
        private ChatServiceInterface $chatService,
    ) {
    }

    public function view(Patient $patient, string $chatId): bool
    {
        return $this->throwAsNotFound(
            $this->patientHasViewRights($patient, $chatId),
        );
    }

    public function sendMessage(Patient $patient, string $chatId): bool
    {
        return $this->throwAsNotFound(
            $this->patientHasEditRights($patient, $chatId),
        );
    }

    private function throwAsNotFound(bool $isAllowed): true
    {
        return $isAllowed ? true : throw new NotFoundHttpException();
    }

    private function patientHasViewRights(
        Patient $patient,
        string $chatId,
    ): bool {
        $chat = $this->chatService->getChatById($chatId);

        $isInvitee = collect($chat?->invitees)
            ->firstWhere('id', $patient->ehr_id);

        $isCreator = $chat?->ownerId === $patient->ehr_id;

        return $chat && ($isInvitee || $isCreator);
    }

    private function patientHasEditRights(
        Patient $patient,
        string $chatId,
    ): bool {
        $chat = $this->chatService->getChatById($chatId);

        $isInvitee = collect($chat?->invitees)
            ->firstWhere('id', $patient->ehr_id);

        return $chat && ! $chat->readOnly && $isInvitee;
    }
}
