<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Controllers;

use Illuminate\Contracts\Auth\Factory;
use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Chats\Domain\Actions\GetChatsActions;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\Response;

final class GetChatsController
{
    public function __invoke(
        GetChatsActions $getChatsActions,
        Factory $auth,
    ): JsonResponse {
        /** @var Patient $user */
        $user = $auth->guard('api')->user();
        $chats = $getChatsActions->execute($user);

        return responder()
            ->success($chats)
            ->respond(Response::HTTP_OK);
    }
}
