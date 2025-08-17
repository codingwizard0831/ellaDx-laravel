<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\CustomModuleDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormTemplateDTO;

/**
 * @phpstan-import-type HealthieCustomModuleForm from EHRFormService
 * @phpstan-import-type HealthieCustomModule from EHRFormService
 */
trait InteractWithFormTemplateDto
{
    protected function formTemplateFields(): array
    {
        return [
            'id',
            'name',
            (new Query('custom_modules'))->setSelectionSet([
                'id',
                'label',
                'options_array',
                'required',
            ]),
        ];
    }

    /**
     * @param HealthieCustomModuleForm $data
    */
    private function toFormTemplateDto(array $data): FormTemplateDTO
    {
        /** @var HealthieCustomModule[] $customModules */
        $customModules = $data['custom_modules'];

        $questions = collect($customModules)
            ->map(fn (array $customModule) => new CustomModuleDTO(
                id: $customModule['id'],
                label: $customModule['label'],
                options: $customModule['options_array'],
                required: $customModule['required']
            ));

        return new FormTemplateDTO(
            id: $data['id'],
            name: $data['name'],
            questions: $questions,
        );
    }
}
