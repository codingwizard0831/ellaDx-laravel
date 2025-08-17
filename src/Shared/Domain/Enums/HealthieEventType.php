<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum HealthieEventType: string
{
    case ChartNoteCreated = 'form_answer_group.created';
    case ChartNoteDeleted = 'form_answer_group.deleted';
    case ChartNoteSigned = 'form_answer_group.signed';
    case ChartNoteLocked = 'form_answer_group.locked';
    case PatientCreated = 'patient.created';
    case MessageCreated = 'message.created';
}
