<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Lightit\Fifty410\IntakeForms\Domain\Listeners\SendWelcomeMessageListener;
use Lightit\Fifty410\Patients\Domain\Events\PatientCreatedEvent;
use Lightit\HersDX\Patients\Domain\Listeners\ChargeHersDXPatientListener;
use Lightit\Shared\App\Events\FormsortSubmissionReceivedEvent;
use Lightit\Shared\App\Events\TestEvent;
use Lightit\Shared\App\Listeners\TestListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        TestEvent::class => [
            TestListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Event::listen(PatientCreatedEvent::class, SendWelcomeMessageListener::class);
        Event::listen(FormsortSubmissionReceivedEvent::class, ChargeHersDXPatientListener::class);
    }

    public function register(): void
    {
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
