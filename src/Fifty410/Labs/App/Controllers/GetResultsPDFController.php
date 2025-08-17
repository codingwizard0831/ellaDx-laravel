<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Controllers;

use Illuminate\Http\JsonResponse;
use Lightit\Fifty410\Labs\Domain\Actions\GetResultsPDFAction;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Shared\App\Exceptions\JunctionRequestException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class GetResultsPDFController
{
    public function __invoke(Lab $lab, GetResultsPDFAction $getResultsPDFAction): StreamedResponse|JsonResponse
    {
        try {
            [$resultsPDF, $fileName] = $getResultsPDFAction->execute($lab->junction_id);

            return response()->streamDownload(
                function () use ($resultsPDF) {
                    echo $resultsPDF;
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
