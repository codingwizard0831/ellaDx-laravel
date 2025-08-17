<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\StateDTO;

final class StateTransformer extends Transformer
{
    public function transform(StateDTO $state): array
    {
        return [
            'code' => $state->code,
        ];
    }
}
