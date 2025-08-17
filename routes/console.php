<?php

use Illuminate\Support\Facades\Artisan;
use Lightit\Shared\App\Console\Commands\EscalateOverdueChartNotesCommand;
use \Illuminate\Support\Facades\Schedule;
use Lightit\Shared\App\Console\Commands\InviteMigratedPatientsToPortalCommand;

Artisan::addCommands([
    EscalateOverdueChartNotesCommand::class,
    InviteMigratedPatientsToPortalCommand::class,
]);

Schedule::command(
    EscalateOverdueChartNotesCommand::class,
    [
        config('app.chart_notes.overdue_timeout_hours'),
    ],
)
    ->everyFiveMinutes();
