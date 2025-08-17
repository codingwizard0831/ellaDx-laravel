<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Actions;

use Illuminate\Contracts\Auth\Factory;
use Tymon\JWTAuth\JWTGuard;

final readonly class LogoutAction
{
    public function __construct(private Factory $authFactory)
    {
    }

    public function execute(): void
    {
        /** @var JWTGuard $guarder */
        $guarder = $this->authFactory->guard('api');
        $guarder->logout(forceForever: true);
    }
}
