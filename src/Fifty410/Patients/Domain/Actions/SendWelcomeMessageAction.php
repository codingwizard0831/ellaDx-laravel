<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Actions;

use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Shared\Domain\InteractWithSupportChat;

final class SendWelcomeMessageAction
{
    use InteractWithSupportChat;

    public function __construct(
        private MessageServiceInterface $messageService,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function execute(string $ehrPatientId): void
    {
        $conversation = $this->getOrCreatePatientConversationWithCustomerSupport($ehrPatientId);

        $messageContent = 'Thank you for creating your account with us. If you ever have any questions or need assistance, don’t hesitate to reach out. You can always use this chat to contact our Customer Support team, and we’ll be happy to help.';

        $this->messageService->sendMessage($conversation->id, $this->getCustomerSupportId(), $messageContent);
    }
}
