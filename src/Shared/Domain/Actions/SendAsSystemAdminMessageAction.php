<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;

final readonly class SendAsSystemAdminMessageAction
{
    public function __construct(
        private MessageServiceInterface $messageService,
    ) {
    }

    public function execute(string $customerSupportId, string $message): void
    {
        $systemAdminId = Config::string('services.healthie.system_admin_user_id');

        $conversation = $this->getOrCreateSystemAdminConversationWithCustomerSupport(
            $customerSupportId,
        );

        $this->messageService->sendMessage($conversation->id, $systemAdminId, $message);
    }

    private function getOrCreateSystemAdminConversationWithCustomerSupport(
        string $customerSupportId,
    ): ConversationDTO {
        $systemAdminId = Config::string('services.healthie.system_admin_user_id');

        $conversations = $this->messageService->listConversations(providerId: $customerSupportId);

        foreach ($conversations as $conversation) {
            if ($conversation->ownerId === $systemAdminId) {
                return $conversation;
            }
        }

        return $this->messageService->createConversation(
            $systemAdminId,
            $customerSupportId,
            'Error Reporting Assistant',
        );
    }
}
