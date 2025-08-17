<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Actions;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Lightit\Fifty410\Patients\App\Requests\Documents\ListPatientDocumentsRequest;
use Lightit\Fifty410\Payment\Domain\Contracts\SuperbillServiceInterface;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;

/**
 * @phpstan-import-type PaginationParams from ListPatientDocumentsRequest
 */
final readonly class ListPatientSuperbillsAction
{
    public function __construct(
        private SuperbillServiceInterface $superbillService,
    ) {
    }

    /**
     * @param PaginationParams $paginationParams
     *
     * @return LengthAwarePaginator<SuperbillDTO>
     **/
    public function execute(
        string $ehrPatientId,
        array $paginationParams,
    ): LengthAwarePaginator {
        $currentPage = $paginationParams['pageIndex'] + 1;
        $perPage = $paginationParams['pageSize'];
        $offset = $paginationParams['offset'];

        $actualOffset = ($currentPage - 1) * $perPage + $offset;

        $result = $this->superbillService->listSuperbillsForPatient(
            $ehrPatientId,
            $perPage,
            $actualOffset,
        );

        return new LengthAwarePaginator(
            items: collect($result['superbills']),
            total: $result['total'],
            perPage: $perPage,
            currentPage: $currentPage,
            options: [
                'path' => Paginator::resolveCurrentPath(),
            ],
        );
    }
}
