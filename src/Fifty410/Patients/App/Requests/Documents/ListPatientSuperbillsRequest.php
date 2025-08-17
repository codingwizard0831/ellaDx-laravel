<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @phpstan-import-type PaginationParams from ListPatientDocumentsRequest
 */
final class ListPatientSuperbillsRequest extends FormRequest
{
    public const PAGE_SIZE = 'pageSize';

    public const PAGE_INDEX = 'pageIndex';

    public const OFFSET = 'offset';

    public function rules(): array
    {
        return [
            self::PAGE_SIZE => ['sometimes', 'integer', 'gte:1'],
            self::PAGE_INDEX => ['sometimes', 'integer', 'gte:0'],
            self::OFFSET => ['sometimes', 'integer', 'gte:0'],
        ];
    }

    /** @return PaginationParams */
    public function paginationParams(): array
    {
        return [
            self::PAGE_SIZE => $this->integer(key: self::PAGE_SIZE, default: 10),
            self::PAGE_INDEX => $this->integer(key: self::PAGE_INDEX, default: 0),
            self::OFFSET => $this->integer(key: self::OFFSET, default: 0),
        ];
    }
}
