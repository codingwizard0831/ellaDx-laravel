<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Lightit\Fifty410\ChartNotes\Domain\Models\ChartNote;

final readonly class DeleteChartNoteAction
{
    public function execute(string $chartNoteId): void
    {
        ChartNote::query()
            ->where('form_answer_group_id', $chartNoteId)
            ->delete();
    }
}
