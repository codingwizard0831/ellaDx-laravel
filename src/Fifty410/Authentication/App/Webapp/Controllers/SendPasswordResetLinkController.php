<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;
use Lightit\Fifty410\Authentication\App\Webapp\Requests\SendPasswordResetLinkRequest;
use Lightit\Fifty410\Authentication\Domain\Actions\SendChangePasswordEmailAction;

final class SendPasswordResetLinkController
{
    public function __invoke(
        SendPasswordResetLinkRequest $request,
        SendChangePasswordEmailAction $action,
    ): JsonResponse {
        $action->execute(
            $request->string(SendPasswordResetLinkRequest::EMAIL)->toString()
        );

        return responder()
            ->success([
                'message' => __(Password::RESET_LINK_SENT),
            ])
            ->respond();
    }
}
