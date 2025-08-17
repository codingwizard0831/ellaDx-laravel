<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Controllers;

use Exception;
use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Authentication\App\Webapp\Transformers\LoginTransformer;
use Lightit\Fifty410\Authentication\Domain\Actions\RefreshTokenAction;

final class RefreshTokenController
{
    /**
     * @throws Exception
     */
    public function __invoke(
        RefreshTokenAction $refreshUserTokenAction,
    ): JsonResponse {
        $userLoginDto = $refreshUserTokenAction->execute();

        return responder()
            ->success(
                $userLoginDto,
                LoginTransformer::class
            )
            ->respond();
    }
}
