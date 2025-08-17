<?php

declare(strict_types=1);

namespace Tests\DataTransferObjectFactories;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatMessageDTO;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;
use Lightit\Shared\App\Integrations\Healthie\InteractWithChatDTO;

/**
 * @phpstan-import-type HealthieInvitee from EHRMessageService
 * @phpstan-import-type HealthieChatMessageCreator from EHRMessageService
 * @phpstan-import-type HealthieChatMessage from EHRMessageService as ChatMessageDTOAttributes
 *
 * @extends DTOFactory<ChatMessageDTO>
 */
final class ChatMessageDTOFactory extends DTOFactory
{
    use InteractWithChatDTO;

    /** @return ChatMessageDTOAttributes */
    public function definition(): array
    {
        return [
            'id' => fake()->uuid(),
            'content' => fake()->sentence(),
            'deleted_by_user' => false,
            'conversation_id' => fake()->uuid(),
            'created_at' => fake()->dateTime()->format('Y-m-d H:i:s O'),
            'viewed' => false,
            'creator' => $this->makeCreator(),
        ];
    }

    public function withId(string $id): static
    {
        return $this->state(fn (array $attributes) => [
            'id' => $id,
        ]);
    }

    public function withCreator(
        string|null $id = null,
        string|null $name = null,
    ): static {
        return $this->state(fn (array $attributes) => [
            'creator' => $this->makeCreator($id, $name),
        ]);
    }

    /**
     * @param ChatMessageDTOAttributes|array{} $attributes
     */
    public function create($attributes = []): ChatMessageDTO
    {
        /** @var ChatMessageDTOAttributes */
        $data = $this->raw($attributes);

        return $this->toMessageDTO($data);
    }

    /**
     * @return HealthieChatMessageCreator
     */
    private function makeCreator(
        string|null $id = null,
        string|null $name = null,
    ): array {
        return [
            'id' => $id ?? fake()->uuid(),
            'name' => $name ?? fake()->name(),
        ];
    }
}
