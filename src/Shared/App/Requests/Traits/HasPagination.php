<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests\Traits;

trait HasPagination
{
    public const PAGE = 'page';

    public const PER_PAGE = 'per_page';

    public function paginationRules(): array
    {
        return [
            self::PAGE => ['sometimes', 'integer', 'gte:1'],
            self::PER_PAGE => ['sometimes', 'integer', 'gte:1'],
        ];
    }

    public function page(): int
    {
        return $this->integer(key: self::PAGE, default: 1);
    }

    public function perPage(int $default = 15): int
    {
        return $this->integer(key: self::PER_PAGE, default: $default);
    }
}
