<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;

final class SuperbillTransformer extends Transformer
{
    public function transform(SuperbillDTO $superbill): array
    {
        return [
            'id' => $superbill->id,
            'amountInCents' => $superbill->priceInCents,
            'status' => $superbill->status,
            'updatedAt' => $superbill->updatedAt,
        ];
    }
}
