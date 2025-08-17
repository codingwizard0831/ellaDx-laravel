<?php

declare(strict_types=1);

namespace Tests\DataTransferObjectFactories;

use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ChatDTO;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;
use Lightit\Shared\App\Integrations\Healthie\InteractWithChatDTO;

/**
 * @phpstan-import-type HealthieInvitee from EHRMessageService
 * @phpstan-import-type HealthieConversationOwner from EHRMessageService
 * @phpstan-import-type HealthieChat from EHRMessageService as ChatDTOAttributes
 *
 * @extends DTOFactory<ChatDTO>
 */
final class ChatDTOFactory extends DTOFactory
{
    use InteractWithChatDTO;

    /** @return ChatDTOAttributes */
    public function definition(): array
    {
        return [
            'id' => fake()->uuid(),
            'name' => fake()->name(),
            'last_message_content' => fake()->sentence(),
            'closed_date' => null,
            'invitees' => [
                $this->makeInvitee(),
            ],
            'owner' => $this->makeOwner(),
        ];
    }

    public function withId(string $id): static
    {
        return $this->state(fn (array $attributes) => [
            'id' => $id,
        ]);
    }

    public function withOwner(
        string|null $id = null,
        string|null $name = null,
    ): static {
        return $this->state(fn (array $attributes) => [
            'owner' => $this->makeOwner($id, $name),
        ]);
    }

    public function withInvitee(
        string|null $id = null,
        string|null $email = null,
        string|null $name = null,
        bool|null $isPatient = null,
    ): static {
        $invitee = $this->makeInvitee($id, $email, $name, $isPatient);

        return $this->state(function (array $attributes) use ($invitee) {
            /** @var HealthieInvitee[]|array{} */
            $currentInvitees = $attributes['invitees'] ?? [];

            return [
                'invitees' => [...$currentInvitees, $invitee],
            ];
        });
    }

    public function withClosedDate(string|null $date): static
    {
        return $this->state(fn (array $attributes) => [
            'closed_date' => $date,
        ]);
    }

    /**
     * @param HealthieInvitee[] $invitees
     */
    public function withInvitees(array $invitees): static
    {
        return $this->state(fn (array $attributes) => [
            'invitees' => $invitees,
        ]);
    }

    public function readOnly(): static
    {
        $this->withClosedDate(null);

        /** @var string[] */
        $readOnlyConversationOwners = config('healthie.chats.read_only_conversation_owners');

        /** @var string */
        $ownerId = fake()->randomElement($readOnlyConversationOwners);

        return $this->withOwner(id: $ownerId);
    }

    /**
     * @param ChatDTOAttributes|array{} $attributes
     */
    public function create($attributes = []): ChatDTO
    {
        /** @var ChatDTOAttributes */
        $data = $this->raw($attributes);

        return $this->toChatDTO($data);
    }

    /**
     * @return HealthieInvitee
     */
    private function makeInvitee(
        string|null $id = null,
        string|null $email = null,
        string|null $name = null,
        bool|null $isPatient = null,
    ): array {
        return [
            'id' => $id ?? fake()->uuid(),
            'email' => $email ?? fake()->safeEmail(),
            'name' => $name ?? fake()->name(),
            'is_patient' => $isPatient ?? fake()->boolean(),
        ];
    }

    /**
     * @return HealthieConversationOwner
     */
    private function makeOwner(
        string|null $id = null,
        string|null $name = null,
    ): array {
        return [
            'id' => $id ?? fake()->uuid(),
            'name' => $name ?? fake()->name(),
        ];
    }
}
