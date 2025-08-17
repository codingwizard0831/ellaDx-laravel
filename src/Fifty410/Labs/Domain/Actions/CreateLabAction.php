<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Actions;

use Illuminate\Support\Facades\Log;
use Lightit\Fifty410\Labs\Domain\DataTransferObjects\CreateLabDTO;
use Lightit\Fifty410\Labs\Domain\Enums\LabStatus;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Products\Domain\Models\Product;

final readonly class CreateLabAction
{
    public function execute(CreateLabDTO $dto): Lab|null
    {
        $labProduct = Product::whereName($dto->labName)->first();
        if (! $labProduct) {
            Log::debug(
                "Trying to create a lab for a test we don't handle",
                [
                    'product_name' => $dto->labName,
                    'junction_id' => $dto->externalId,
                ],
            );

            return null;
        }

        return Lab::firstOrCreate([
            'junction_id' => $dto->externalId,
            'patient_id' => $dto->patientId,
            'product_id' => $labProduct->id,
        ], [
            'status' => LabStatus::Received,
        ]);
    }
}
