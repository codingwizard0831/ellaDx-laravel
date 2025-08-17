<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Lightit\Fifty410\Chats\App\Policies\ChatPolicy;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Patients\App\Policies\DocumentPolicy;
use Lightit\Fifty410\Patients\Domain\Contracts\ChatServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\DocumentServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\StateServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Fifty410\Payment\App\Integrations\Stripe\EHRProductService;
use Lightit\Fifty410\Payment\Domain\Contracts\ProductServiceInterface;
use Lightit\Fifty410\Payment\Domain\Contracts\SuperbillServiceInterface;
use Lightit\Fifty410\Tasks\Domain\Contracts\ProviderServiceInterface;
use Lightit\Fifty410\Tasks\Domain\Contracts\TaskServiceInterface;
use Lightit\Shared\App\Integrations\Healthie\EHRDocumentService;
use Lightit\Shared\App\Integrations\Healthie\EHRFormService;
use Lightit\Shared\App\Integrations\Healthie\EHRMessageService;
use Lightit\Shared\App\Integrations\Healthie\EHRPatientService;
use Lightit\Shared\App\Integrations\Healthie\EHRProviderService;
use Lightit\Shared\App\Integrations\Healthie\EHRStateService;
use Lightit\Shared\App\Integrations\Healthie\EHRSuperbillService;
use Lightit\Shared\App\Integrations\Healthie\EHRTaskService;

/**
 * @phpstan-type Abilities array<string>
 * @phpstan-type PolicyConfigArray array<class-string, Abilities>
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
        $this->app->bind(PatientServiceInterface::class, EHRPatientService::class);
        $this->app->bind(DocumentServiceInterface::class, EHRDocumentService::class);
        $this->app->bind(FormServiceInterface::class, EHRFormService::class);
        $this->app->bind(StateServiceInterface::class, EHRStateService::class);
        $this->app->bind(MessageServiceInterface::class, EHRMessageService::class);
        $this->app->bind(ChatServiceInterface::class, EHRMessageService::class);
        $this->app->bind(SuperbillServiceInterface::class, EHRSuperbillService::class);
        $this->app->bind(ProviderServiceInterface::class, EHRProviderService::class);
        $this->app->bind(TaskServiceInterface::class, EHRTaskService::class);
        $this->app->bind(ProductServiceInterface::class, EHRProductService::class);

        // migrate to auth service provider (like we made for fifty)
        $this->registerPolicyAbilities(
            [
                DocumentPolicy::class =>
                    [DocumentPolicy::UPDATE, DocumentPolicy::DOWNLOAD, DocumentPolicy::DELETE],
                ChatPolicy::class =>
                    [ChatPolicy::VIEW, ChatPolicy::SEND_MESSAGE],
            ],
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        DB::prohibitDestructiveCommands($this->app->isProduction());

        ResetPassword::toMailUsing(function (mixed $user, string $token) {
            /** @var CanResetPassword&Patient $user */
            $hasBeenPasswordSet = $user->hasPassword();

            $url = $hasBeenPasswordSet
                ? Config::string('app.reset_password_url')
                : Config::string(
                    'app.setup_password_url',
                );
            $view = $hasBeenPasswordSet ? 'emails.reset-password' : 'emails.set-password';
            $subject = $hasBeenPasswordSet ? 'Reset Password Notification' : 'Setup Password Notification';

            return (new MailMessage())
                ->subject($subject)
                ->markdown($view, [
                    'url' => "$url?" . http_build_query([
                        'token' => $token,
                        'email' => Crypt::encryptString($user->getEmailForPasswordReset()),
                    ]),
                ]);
        });

        Password::defaults(
            fn () => Password::min(8)
                ->max(255)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
        );

        Relation::enforceMorphMap([
            'lab' => Lab::class,
            'patient' => Patient::class,
        ]);
    }

    /**
     * @param PolicyConfigArray $config
     */
    private function registerPolicyAbilities(array $config): void
    {
        foreach ($config as $policyClass => $abilities) {
            foreach ($abilities as $ability) {
                Gate::define($ability, [$policyClass, $ability]);
            }
        }
    }
}
