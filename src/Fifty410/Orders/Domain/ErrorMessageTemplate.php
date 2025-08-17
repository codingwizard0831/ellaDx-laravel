<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain;

use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Orders\Domain\Enums\ErrorType;

final readonly class ErrorMessageTemplate
{
    public static function generate(ErrorDTO $error): string
    {
        $chartNoteId = $error->formAnswerGroupDTO->id;
        $patientName = $error->formAnswerGroupDTO->patient->fullName;

        return match ($error->type) {
            ErrorType::System => "🚨 System Error 🚨\n\nAn unexpected error occurred while locking the chart note with ID: {$chartNoteId} for patient {$patientName}.\n\nError Details:\n{$error->details}",
            ErrorType::FormatValidation => "⚠️ Format Validation Error ⚠️\n\nThe chart note with ID: {$chartNoteId} for patient {$patientName} encountered a validation issue.\n\nError Details:\n{$error->details}",
        };
    }
}
