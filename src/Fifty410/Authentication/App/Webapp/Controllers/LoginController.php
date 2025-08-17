<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Authentication\App\Webapp\Requests\LoginRequest;
use Lightit\Fifty410\Authentication\App\Webapp\Transformers\LoginTransformer;
use Lightit\Fifty410\Authentication\Domain\Actions\LoginAction;

final readonly class LoginController
{
    public function __invoke(
        LoginRequest $request,
        LoginAction $userLoginAction,
    ): JsonResponse {
        $result = $userLoginAction->execute($request->toDto());

        return responder()
            ->success(
                $result,
                LoginTransformer::class,
            )
            ->respond();
    }
}
