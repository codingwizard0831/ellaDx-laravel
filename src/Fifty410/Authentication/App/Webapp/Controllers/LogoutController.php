<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Authentication\Domain\Actions\LogoutAction;
use Symfony\Component\HttpFoundation\Response;

final class LogoutController
{
    public function __invoke(LogoutAction $logoutAction): JsonResponse
    {
        $logoutAction->execute();

        return responder()
            ->success()
            ->respond(Response::HTTP_NO_CONTENT);
    }
}
