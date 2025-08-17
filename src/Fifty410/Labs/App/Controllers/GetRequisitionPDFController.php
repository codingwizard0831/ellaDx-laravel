<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Labs\Domain\Actions\GetRequisitionPDFAction;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Shared\App\Exceptions\JunctionRequestException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class GetRequisitionPDFController
{
    public function __invoke(
        Lab $lab,
        GetRequisitionPDFAction $getRequisitionPDFAction,
    ): StreamedResponse|JsonResponse {
        try {
            [$requisitionPDF, $fileName] = $getRequisitionPDFAction->execute($lab->junction_id);

            return response()->streamDownload(
                function () use ($requisitionPDF) {
                    echo $requisitionPDF;
                },
                name: $fileName,
                headers: ['Content-Type' => 'application/pdf'],
            );
        } catch (JunctionRequestException $e) {
            return response()->json([
                'error' => [
                    'message' => $e->getMessage(),
                ],
            ], $e->getCode());
        }
    }
}
