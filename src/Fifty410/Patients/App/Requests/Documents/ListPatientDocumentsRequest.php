<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lightit\Shared\App\Integrations\Healthie\Enums\DocumentTypeEnum;

/**
 * @phpstan-type PaginationParams array{pageSize: int, pageIndex: int, offset: int}
 */
final class ListPatientDocumentsRequest extends FormRequest
{
    public const PAGE_SIZE = 'pageSize';

    public const PAGE_INDEX = 'pageIndex';

    public const OFFSET = 'offset';

    public const TYPE = 'type';

    public function rules(): array
    {
        return [
            self::PAGE_SIZE => ['sometimes', 'integer', 'gte:1'],
            self::PAGE_INDEX => ['sometimes', 'integer', 'gte:0'],
            self::OFFSET => ['sometimes', 'integer', 'gte:0'],
            self::TYPE => ['nullable', 'string', Rule::enum(DocumentTypeEnum::class)],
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

    public function documentType(): DocumentTypeEnum|null
    {
        return $this->enum(self::TYPE, DocumentTypeEnum::class);
    }
}
