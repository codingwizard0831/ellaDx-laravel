<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Actions;

use Illuminate\Events\Dispatcher;
use Lightit\Fifty410\Chats\App\Events\ChatsUpdatedEvent;
use Lightit\Fifty410\Chats\Domain\DataTransferObjects\CreateChatDTO;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Tasks\Domain\Contracts\ProviderServiceInterface;
use Lightit\Shared\Domain\DataTransferObjects\ProviderDTO;

final readonly class CreateChatAction
{
    public function __construct(
        private Dispatcher $dispatcher,
        private ChatServiceInterface $messageService,
        private ProviderServiceInterface $providerService,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function execute(CreateChatDTO $createChatDTO): void
    {
        $providers = $this->providerService->listProviders();

        /** @var ProviderDTO|null $provider */
        $provider = collect($providers)->firstWhere('id', $createChatDTO->receiverId);

        if (! $provider) {
            throw new \Exception('Provider not found');
        }

        $chat = $this->messageService->createChat(
            $createChatDTO->senderId,
            $provider->id,
            $provider->firstName . ' ' . $provider->lastName
        );

        $this->dispatcher->dispatch(new ChatsUpdatedEvent($chat, $createChatDTO->senderId));
    }
}
