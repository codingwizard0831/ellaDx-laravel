<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Lightit\Fifty410\ChartNotes\Domain\Models\ChartNote;
use Lightit\Shared\Domain\DataTransferObjects\HealthieWebHookDto;
use Lightit\Shared\Domain\Enums\ChartNoteState;
use Lightit\Shared\Domain\Enums\HealthieEventType;

final readonly class UpsertChartNoteAction
{
    public function execute(HealthieWebHookDto $dto): void
    {
        $pendingNote = ChartNote::query()
            ->where('form_answer_group_id', $dto->resourceId)
            ->first();

        if (! $pendingNote) {
            ChartNote::create([
                'form_answer_group_id' => $dto->resourceId,
                'state' => ChartNoteState::Created->value,
                'created_at' => now(),
            ]);

            return;
        }

        if ($dto->eventType === HealthieEventType::ChartNoteSigned) {
            ChartNote::query()
                ->where('form_answer_group_id', $dto->resourceId)
                ->update(['state' => ChartNoteState::Signed->value]);
        }
    }
}
