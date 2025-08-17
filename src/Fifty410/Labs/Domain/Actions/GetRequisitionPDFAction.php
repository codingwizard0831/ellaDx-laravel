<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Actions;

use Lightit\Shared\App\Integrations\Junction\JunctionService;

final readonly class GetRequisitionPDFAction
{
    public function __construct(
        private JunctionService $junctionService,
    ) {
    }

    /**
     * @return array{string, string}
     */
    public function execute(string $labJunctionId): array
    {
        $pdfContent = $this->junctionService->getRequisitionPDF($labJunctionId);

        $fileName = "{$labJunctionId}-requisition.pdf";

        return [$pdfContent, $fileName];
    }
}
