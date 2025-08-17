<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Illuminate\Support\Carbon;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;

/**
 * @phpstan-import-type HealthieSuperBill from EHRSuperbillService
 */
trait InteractWithSuperbillDTO
{
    use InteractWithPatientDto;

    protected function superbillFields(): array
    {
        return [
            'id',
            'amount_paid',
            'status',
            'updated_at',
            'dietitian_id',
            (new Query('patient'))
                ->setSelectionSet($this->patientFields()),
        ];
    }

    /**
     * @param HealthieSuperBill $data
     */
    protected function toSuperbillDto(array $data): SuperbillDTO
    {
        return new SuperbillDTO(
            id: $data['id'],
            priceInCents: (int) (floatval($data['amount_paid']) * 100),
            status: $data['status'],
            updatedAt: Carbon::parse($data['updated_at']),
            dietitianId: $data['dietitian_id'],
            patient: $this->toPatientDto($data['patient']),
        );
    }
}
