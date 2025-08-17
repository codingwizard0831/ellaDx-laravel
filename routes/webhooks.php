<?php

declare(strict_types=1);


use Illuminate\Support\Facades\Route;
use Lightit\Fifty410\Patients\App\Controllers\HealthiePatientCreatedController;
use Lightit\Shared\App\Controllers\HealthieChartNoteCreatedController;
use Lightit\Shared\App\Controllers\HealthieChartNoteDeletedController;
use Lightit\Shared\App\Controllers\HealthieConversationNoteCreatedController;
use Lightit\Shared\App\Controllers\HealthieLockedChartNoteController;
use Lightit\Shared\App\Controllers\HealthieSignedChartNoteController;
use Lightit\Shared\App\Controllers\HandleFormsortAnswerSubmittedController;
use Lightit\Shared\App\Controllers\JunctionEventsController;
use Lightit\Shared\App\Controllers\StripeEventsController;
use Lightit\Shared\App\Middlewares\FormsortTokenMiddleware;
use Lightit\Shared\App\Middlewares\StripeWebhookSignatureMiddleware;
use Lightit\Shared\App\Middlewares\VerifySvixWebhookMiddleware;

Route::prefix('healthie')
    ->name('healthie.')
    ->group(static function () {
        Route::post('/patient-created-event', HealthiePatientCreatedController::class)
            ->name('patient-created-event');

        Route::post('/chart-create-event', HealthieChartNoteCreatedController::class)
            ->name('chart-create-event');
        Route::post('/chart-sign-event', HealthieSignedChartNoteController::class)
            ->name('chart-sign-event');
        Route::post('/chart-lock-event', HealthieLockedChartNoteController::class)
            ->name('chart-lock-event');
        Route::post('/chart-delete-event', HealthieChartNoteDeletedController::class)
            ->name('chart-delete-event');

        Route::post('/message-created-event', HealthieConversationNoteCreatedController::class)
            ->name('message-created-event');
    });

Route::post('/formsort', HandleFormsortAnswerSubmittedController::class)
    ->name('formsort')
    ->middleware(FormsortTokenMiddleware::class);

Route::prefix('junction')
    ->middleware(VerifySvixWebhookMiddleware::class)
    ->name('junction.')
    ->group(static function () {
        Route::post('/events', JunctionEventsController::class)
            ->name('events');
    });

Route::prefix('stripe')
    ->middleware(StripeWebhookSignatureMiddleware::class)
    ->name('stripe.')
    ->group(static function () {
        Route::post('/events', StripeEventsController::class)
            ->name('events');
    });