<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain;

use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;

trait InteractWithSupportChat
{
    private MessageServiceInterface $messageService;

    /**
     * @throws \Exception
     */
    public function getOrCreatePatientConversationWithCustomerSupport(string $ehrPatientId): ConversationDTO
    {
        $customerSupportId = $this->getCustomerSupportId();

        $conversations = $this->messageService->listConversations(
            patientId: $ehrPatientId,
        );

        foreach ($conversations as $conversation) {
            if ($conversation->ownerId === $customerSupportId) {
                return $conversation;
            }
        }

        return $this->messageService->createConversation(
            $customerSupportId,
            $ehrPatientId,
            'Customer Support',
        );
    }

    /**
     * @throws \Exception
     */
    protected function getOrCreateSystemAdminConversationWithCustomerSupport(): ConversationDTO
    {
        $customerSupportId = $this->getCustomerSupportId();
        $systemAdminId = $this->getSystemAdminId();

        $conversations = $this->messageService->listConversations(
            providerId: $customerSupportId,
        );

        foreach ($conversations as $conversation) {
            if ($conversation->ownerId === $systemAdminId) {
                return $conversation;
            }
        }

        return $this->messageService->createConversation(
            $systemAdminId,
            $customerSupportId,
            'System Alerts',
        );
    }

    protected function getCustomerSupportId(): string
    {
        /** @var string|null $customerSupportId */
        $customerSupportId = config('services.healthie.customer_support_user_id');

        return $customerSupportId ?? throw new \Exception('Customer support ID not found');
    }

    /**
     * @throws \Exception
     */
    protected function getSystemAdminId(): string
    {
        /** @var string|null $systemAdminId */
        $systemAdminId = config('services.healthie.system_admin_user_id');

        return $systemAdminId ?? throw new \Exception('System admin ID not found');
    }
}
