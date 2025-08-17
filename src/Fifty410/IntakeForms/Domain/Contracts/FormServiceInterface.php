<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Contracts;

use Illuminate\Support\Collection;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormTemplateDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;

interface FormServiceInterface
{
    public function getFormTemplate(string $id): FormTemplateDTO;

    public function getFormAnswerGroupById(string $id): FormAnswerGroupDTO;

    /**
     * @param Collection<int, FormAnswerDTO> $answers
     */
    public function storeFormAnswers(
        FormTemplateDTO $form,
        PatientDTO $patient,
        Collection $answers,
    ): FormAnswerGroupDTO;
}
