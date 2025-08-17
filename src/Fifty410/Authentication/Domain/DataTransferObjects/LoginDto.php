<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\DataTransferObjects;

final readonly class LoginDto
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }
}
