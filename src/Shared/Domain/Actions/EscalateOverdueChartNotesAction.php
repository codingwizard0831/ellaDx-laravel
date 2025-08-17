<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Contracts\Notifications\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\ChartNotes\Domain\Models\ChartNote;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\Notifications\OverdueChartNoteNotification;

final readonly class EscalateOverdueChartNotesAction
{
    public function __construct(
        private Factory $notificationFactory,
    ) {
    }

    public function execute(int $thresholdHours): void
    {
        $threshold = now()->subHours($thresholdHours);

        /** @var Collection<int, ChartNote> $overdueChartNotes */
        $overdueChartNotes = ChartNote::query()
            ->where('last_reminder_at', '<=', $threshold)
            ->orWhere(
                fn ($query) => $query
                    ->whereNull('last_reminder_at')
                    ->where('created_at', '<=', $threshold)
            )
            ->get();

        if ($overdueChartNotes->isEmpty()) {
            return;
        }

        ChartNote::query()
            ->whereIn('form_answer_group_id', $overdueChartNotes->pluck('form_answer_group_id'))
            ->update(['last_reminder_at' => now()]);

        $customerSupportId = Config::string('services.healthie.customer_support_user_id');

        foreach ($overdueChartNotes as $note) {
            $this->notificationFactory->send(
                new PatientDTO($customerSupportId, '', '', '', '', '', '', null, null),
                new OverdueChartNoteNotification(chartNote: $note),
            );
        }
    }
}
