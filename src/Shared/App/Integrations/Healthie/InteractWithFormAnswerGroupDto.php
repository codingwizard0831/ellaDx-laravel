<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Query;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerCollection;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormSignatureDTO;

/**
 * @phpstan-import-type HealthieFormAnswerGroup from EHRFormService
 * @phpstan-import-type HealthieFormAnswer from EHRFormService
 * @phpstan-import-type HealthieUser from EHRPatientService
 * @phpstan-import-type HealthieCustomModuleForm from EHRFormService
 * @phpstan-import-type HealthieProvider from EHRProviderService
 */
trait InteractWithFormAnswerGroupDto
{
    use InteractWithPatientDto;
    use InteractWithProviderDto;

    protected function formAnswerGroupFields(): array
    {
        return [
            'id',
            'finished',
            'created_at',
            (new Query('custom_module_form'))->setSelectionSet([
                'id',
                'name',
            ]),
            (new Query('form_answers'))->setSelectionSet([
                'custom_module_id',
                'answer',
            ]),
            (new Query('filler'))->setSelectionSet([
                'id',
            ]),
            (new Query('user'))->setSelectionSet($this->patientFields()),
            (new query('form_answer_group_signings'))
                ->setSelectionSet($this->signersFields()),
        ];
    }

    protected function messageFields(): array
    {
        return [
            'message',
            'field',
        ];
    }

    private function signersFields(): array
    {
        return [
            'created_at',
            'id',
            'form_answer_group_id',
            (new Query('user'))
                ->setSelectionSet($this->providerFields()),
        ];
    }

    /**
     * @param HealthieFormAnswer[] $data
     *
     * @return FormAnswerCollection<int, FormAnswerDTO>
     */
    protected function toChartNotAnswerDTO(array $data, string $patientId): FormAnswerCollection
    {
        $collection = new FormAnswerCollection();
        array_map(fn (array $answer) => $collection->push(new FormAnswerDTO(
            answer: $answer['answer'],
            customModuleId: $answer['custom_module_id'],
            userId: $patientId,
        )), $data);

        return $collection;
    }

    /**
     * @param HealthieFormAnswerGroup $data
     */
    private function toFormAnswerGroupDto(array $data): FormAnswerGroupDTO
    {
        /** @var HealthieFormAnswer[] $formAnswers */
        $formAnswers = $data['form_answers'];

        /** @var HealthieUser $patient */
        $patient = $data['user'];

        /** @var HealthieCustomModuleForm $customModuleForm */
        $customModuleForm = $data['custom_module_form'];

        return new FormAnswerGroupDTO(
            id: $data['id'],
            fillerId: $data['filler']['id'],
            patient: $this->toPatientDto($patient),
            customModuleFormId: $customModuleForm['id'],
            customModuleFormName: $customModuleForm['name'],
            finished: $data['finished'],
            answers: $this->toChartNotAnswerDTO($formAnswers, $patient['id']),
            signers: collect($data['form_answer_group_signings'])
                ->map(fn (array $signer) => new FormSignatureDTO(
                    id: $signer['id'],
                    createdAt: $signer['created_at'],
                    formAnswerGroupId: $signer['form_answer_group_id'],
                    provider: $this->toProviderDTO($signer['user']),
                ))
        );
    }
}
