<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\Variable;
use Illuminate\Support\Collection;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormTemplateDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

/**
 * @phpstan-import-type HealthieUser from EHRPatientService
 * @phpstan-import-type HealthieProvider from EHRProviderService
 *
 * @phpstan-type HealthieLocation array{id: string, city: string, country: string, line1: string, line2: string|null, state: string, zip: string}
 * @phpstan-type HealthieFormAnswer array{custom_module_id: string, answer: string}
 * @phpstan-type HealthieCustomModule array{id: string, label: string, options_array: string[], required: bool, parent_custom_module_id: string}
 * @phpstan-type HealthieCustomModuleForm array{id: string, name:string, custom_modules: HealthieCustomModule[]}
 * @phpstan-type HealthieFormAnswerGroup array{id: string, filler: array{id: string}, finished: bool, form_answers: HealthieFormAnswer[], user: HealthieUser, custom_module_form: array{id:string, name:string}, form_answer_group_signings: list<array{id: string,created_at: string,form_answer_group_id: string, user: HealthieProvider}>}
 */
final class EHRFormService implements FormServiceInterface
{
    use InteractWithFormTemplateDto;
    use InteractWithFormAnswerGroupDto;

    public function __construct(
        protected HealthieClient $client,
    ) {
    }

    public function getFormTemplate(string $id): FormTemplateDTO
    {
        $query = (new Query('customModuleForm'))
            ->setArguments([
                'id' => $id,
            ])
            ->setSelectionSet($this->formTemplateFields());

        /** @var HealthieCustomModuleForm $form */
        $form = $this->client->makeRequest($query)['customModuleForm'];

        return $this->toFormTemplateDto($form);
    }

    public function getFormAnswerGroupById(string $id): FormAnswerGroupDTO
    {
        $query = (new Query('formAnswerGroup'))
            ->setArguments(['id' => $id])
            ->setSelectionSet($this->formAnswerGroupFields());

        /** @var HealthieFormAnswerGroup $answerGroup */
        $answerGroup = $this->client->makeRequest($query)['formAnswerGroup'];

        return $this->toFormAnswerGroupDto($answerGroup);
    }

    public function storeFormAnswers(
        FormTemplateDTO $form,
        PatientDTO $patient,
        Collection $answers,
    ): FormAnswerGroupDTO {
        $mutation = (new Mutation('createFormAnswerGroup'))
            ->setVariables([new Variable('input', 'createFormAnswerGroupInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('form_answer_group'))->setSelectionSet($this->formAnswerGroupFields()),
                (new Query('messages'))->setSelectionSet($this->messageFields()),
            ]);

        $formAnswers = $answers
            ->map(fn (FormAnswerDTO $answer) => $answer->toArrayForHealthie())
            ->toArray();

        $input = [
            'finished' => true,
            'custom_module_form_id' => $form->id,
            'form_answers' => $formAnswers,
            'user_id' => $patient->id,
        ];

        $response = $this->client->makeRequest($mutation, [
            'input' => $input,
        ], 'createFormAnswerGroup');

        /** @var HealthieFormAnswerGroup */
        $answerGroup = $response['form_answer_group'];

        return $this->toFormAnswerGroupDto($answerGroup);
    }
}
