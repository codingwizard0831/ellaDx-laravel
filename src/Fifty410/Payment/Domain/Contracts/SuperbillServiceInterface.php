<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Contracts;

use Illuminate\Http\Client\Response;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\CreateSuperbillDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;

interface SuperbillServiceInterface
{
    public function createSuperbill(CreateSuperbillDTO $dto): SuperbillDto;

    public function getSuperbillById(string $ehrSuperbillId): SuperbillDTO|null;

    /** @return array{total: int, superbills: SuperbillDTO[]} */
    public function listSuperbillsForPatient(string $ehrPatientId, int $pageSize, int $offset): array;

    public function download(string $superbillId): Response;
}
