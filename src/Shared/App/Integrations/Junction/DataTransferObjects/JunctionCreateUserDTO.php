<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\DataTransferObjects;

final readonly class JunctionCreateUserDTO
{
    public function __construct(
        public string $clientUserId,
    ) {
    }
}
