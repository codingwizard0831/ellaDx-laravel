<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdateDocumentDTO;

final class UpdateDocumentRequest extends FormRequest
{
    public const NAME = 'name';

    public function rules(): array
    {
        return [
            self::NAME => ['required', 'string', 'min:1', 'max:50'],
        ];
    }

    public function toDto(): UpdateDocumentDTO
    {
        return new UpdateDocumentDTO(
            displayName: $this->string(self::NAME)->toString(),
        );
    }
}
