<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Resources\Json\JsonResource;
use Lightit\Fifty410\Labs\App\Requests\ListPatientLabsRequest;
use Lightit\Fifty410\Labs\App\Resources\LabResource;
use Lightit\Fifty410\Labs\Domain\Actions\GetPatientLabsAction;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final readonly class ListPatientLabsController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        ListPatientLabsRequest $request,
        GetPatientLabsAction $action,
    ): JsonResource {
        $labs = $action->execute(
            $loggedInPatient,
        );

        return LabResource::collection(
            $labs->simplePaginate(perPage: $request->perPage(), page: $request->page()),
        );
    }
}
