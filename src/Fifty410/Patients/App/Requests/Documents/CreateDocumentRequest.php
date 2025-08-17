<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests\Documents;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\File;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\CreateDocumentDTO;

final class CreateDocumentRequest extends FormRequest
{
    public const NAME = 'name';

    public const FILE = 'file';

    private const MAX_FILE_SIZE = '40mb';

    private const ALLOWED_FILE_TYPES = ['pdf', 'jpg', 'jpeg', 'png'];

    public function prepareForValidation(): void
    {
        if (! $this->filled('data')) {
            return;
        }

        /** @var string $data */
        $data = $this->input('data');

        /** @var array $arrayData */
        $arrayData = json_decode($data, true);

        $this->merge($arrayData);
    }

    public function rules(): array
    {
        return [
            self::NAME => ['required', 'string', 'min:1', 'max:50'],
            self::FILE => [
                'required',
                File::types(self::ALLOWED_FILE_TYPES)
                    ->max(self::MAX_FILE_SIZE),
            ],
        ];
    }

    public function toDto(): CreateDocumentDTO
    {
        /** @var UploadedFile $file */
        $file = $this->file(self::FILE);

        return new CreateDocumentDTO(
            displayName: $this->string(self::NAME)->toString(),
            file: $file,
        );
    }
}
