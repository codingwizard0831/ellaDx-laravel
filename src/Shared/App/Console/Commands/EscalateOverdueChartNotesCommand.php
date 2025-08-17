<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Console\Commands;

use Illuminate\Console\Command;
use Lightit\Shared\Domain\Actions\EscalateOverdueChartNotesAction;

final class EscalateOverdueChartNotesCommand extends Command
{
    protected $signature = 'chart-notes:escalate-overdue {hours-overdue}';

    protected $description = 'Escalate chart notes to customer support that have exceeded their pending time threshold';

    public function handle(EscalateOverdueChartNotesAction $action): int
    {
        try {
            $hours = $this->argument('hours-overdue');

            $action->execute((int) $hours);
            $this->info('Successfully escalated overdue chart notes');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed to escalate overdue chart notes: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
