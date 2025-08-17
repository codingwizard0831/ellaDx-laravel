<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ConversationDTO;

/**
 * @phpstan-import-type HealthieConversationMemberships from EHRMessageService
 */
trait InteractWithConversationDto
{
    protected function noteFields(): array
    {
        return [
            (new Query('note'))->setSelectionSet([
                'id',
                'content',
                'user_id',
            ]),
        ];
    }

    protected function conversationOwnerFields(): array
    {
        return [
            'id',
            (new Query('owner'))->setSelectionSet([
                'id',
                'name',
            ]),
        ];
    }

    /**
     * @param HealthieConversationMemberships $data
     */
    protected function toConversationDTO(array $data): ConversationDTO
    {
        return new ConversationDTO(
            id: $data['convo']['id'],
            ownerId: $data['convo']['owner']['id'],
        );
    }
}
