<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\App\Webapp\Transformers;

use Flugg\Responder\Transformers\Transformer;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\LoginResultDto;
use Lightit\Fifty410\Patients\App\Transformers\PatientTransformer;

final class LoginTransformer extends Transformer
{
    public function transform(LoginResultDto $dto): array
    {
        return [
            'accessToken' => $dto->accessToken,
            'tokenType' => $dto->tokenType,
            'expiresIn' => $dto->expiresIn,
            'patient' => (new PatientTransformer())->transform($dto->patient),
        ];
    }
}
