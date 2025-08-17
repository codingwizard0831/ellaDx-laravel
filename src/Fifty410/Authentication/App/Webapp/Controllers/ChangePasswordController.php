<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;
use Lightit\Fifty410\Authentication\App\Webapp\Requests\ChangePasswordRequest;
use Lightit\Fifty410\Authentication\Domain\Actions\ChangePasswordAction;

final class ChangePasswordController
{
    public function __invoke(ChangePasswordRequest $request, ChangePasswordAction $action): JsonResponse
    {
        $action->execute($request->toDto());

        return responder()
            ->success([
                'message' => __(Password::PASSWORD_RESET),
            ])
            ->respond();
    }
}
