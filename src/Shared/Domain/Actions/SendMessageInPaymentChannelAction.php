<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;

final readonly class SendMessageInPaymentChannelAction
{
    public function __construct(
        private MessageServiceInterface $messageService,
    ) {
    }

    public function execute(string $patientId, string $message): void
    {
        $conversation = $this->getOrCreatePaymentConversationWith(
            $patientId,
        );

        $sender = $this->getUserPaymentId();

        $this->messageService->sendMessage($conversation->id, $sender, $message);
    }

    private function getOrCreatePaymentConversationWith(
        string $patientId,
    ): ConversationDTO {
        $sender = $this->getUserPaymentId();

        $conversations = $this->messageService->listConversations(patientId: $patientId);

        foreach ($conversations as $conversation) {
            if ($conversation->ownerId === $sender) {
                return $conversation;
            }
        }

        return $this->messageService->createConversation(
            $sender,
            $patientId,
            'Payments',
        );
    }

    private function getUserPaymentId(): string
    {
        return Config::string('services.healthie.payment_user_id');
    }
}
