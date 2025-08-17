<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\IntakeForms\App\Requests\LabsIntakeFormRequest;
use Lightit\Fifty410\IntakeForms\App\Resources\PaymentRequiresActionResource;
use Lightit\Fifty410\IntakeForms\Domain\Actions\LabsIntakeFormAction;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentIntentDTO;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentRequiresActionDTO;

final readonly class LabsIntakeFormController
{
    public function __invoke(
        LabsIntakeFormRequest $request,
        LabsIntakeFormAction $action,
    ): JsonResponse {
        $result = $action->execute($request->toDto());

        return match ($result::class) {
            PaymentIntentDTO::class => responder()->success()->respond(JsonResponse::HTTP_CREATED),
            PaymentRequiresActionDTO::class => PaymentRequiresActionResource::make($result)
                ->response()
                ->setStatusCode(JsonResponse::HTTP_OK)
        };
    }
}
