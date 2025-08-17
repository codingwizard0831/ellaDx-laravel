<?php

declare(strict_types=1);

namespace Lightit\Fifty410\ChartNotes\Domain\Actions;

use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\ChartNotes\Domain\Models\ChartNote;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieMessageAction;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;
use Lightit\Shared\Domain\Enums\ChartNoteState;
use Lightit\Shared\Domain\InteractWithSupportChat;
use RuntimeException;

final class SendOverdueChartNoteMessageAction implements HealthieMessageAction
{
    use InteractWithSupportChat;

    public function __construct(
        private MessageServiceInterface $messageService,
        private FormServiceInterface $formService,
    ) {
    }

    /**
     * @param HealthieNotificationDTO<ChartNote> $dto
     */
    public function execute(HealthieNotificationDTO $dto): void
    {
        $form = $this->formService->getFormAnswerGroupById($dto->data->form_answer_group_id);

        $this->messageService->sendMessage(
            conversationId: $this->getOrCreateSystemAdminConversationWithCustomerSupport()->id,
            senderId: $this->getSystemAdminId(),
            messageContent: $this->makeMessageContent(
                note: $dto->data,
                patient: $form->patient,
            ),
        );
    }

    private function makeMessageContent(ChartNote $note, PatientDTO $patient): string
    {
        $healthieUrl = Config::string('services.healthie.url');

        $status = match ($note->state) {
            ChartNoteState::Created->value => 'Pending Signature and Lock',
            ChartNoteState::Signed->value => 'Signed but Pending Lock',
            default => throw new RuntimeException('Unexpected state'),
        };

        return <<<HTML
        ⚠️ Pending Review Required ⚠️
        <ul>
            <li><strong>Status:</strong> {$status}</li>
            <li><strong>Created:</strong> {$note->created_at}</li>
            <li><strong>Patient:</strong> {$patient->fullName}</li>
        </ul>

        <br><a href="{$healthieUrl}/users/{$patient->id}/private_notes/{$note->form_answer_group_id}">View Chart Note</a>
        HTML;
    }
}
