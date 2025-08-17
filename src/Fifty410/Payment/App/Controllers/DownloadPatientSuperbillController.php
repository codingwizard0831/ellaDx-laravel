<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\App\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Container\Attributes\RouteParameter;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Fifty410\Payment\Domain\Actions\DownloadPatientSuperbillAction;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class DownloadPatientSuperbillController
{
    public function __invoke(
        #[CurrentUser]
        Patient $loggedInPatient,
        #[RouteParameter('superbill')]
        string $superbillId,
        DownloadPatientSuperbillAction $downloadPatientSuperbillAction,
    ): StreamedResponse {
        $response = $downloadPatientSuperbillAction->execute($loggedInPatient->ehr_id, $superbillId);

        return response()->streamDownload(
            function () use ($response) {
                echo $response->body();
            },
            name: "superbill-{$superbillId}",
            headers: ['Content-Type' => $response->header('Content-Type')],
        );
    }
}
