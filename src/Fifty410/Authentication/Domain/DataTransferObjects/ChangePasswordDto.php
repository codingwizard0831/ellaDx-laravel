<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\DataTransferObjects;

final readonly class ChangePasswordDto
{
    public function __construct(
        public string $email,
        public string $token,
        public string $password,
    ) {
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
