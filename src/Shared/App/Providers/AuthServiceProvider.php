<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as BaseAuthServiceProvider;
use Lightit\Fifty410\Labs\App\Policies\LabDocumentsPolicy as PoliciesLabDocumentsPolicy;
use Lightit\Fifty410\Labs\Domain\Models\Lab;

final class AuthServiceProvider extends BaseAuthServiceProvider
{
    protected $policies = [
        Lab::class => PoliciesLabDocumentsPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
