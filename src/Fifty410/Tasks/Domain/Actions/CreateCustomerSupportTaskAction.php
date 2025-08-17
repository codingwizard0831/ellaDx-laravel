<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Tasks\Domain\Actions;

use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\Tasks\Domain\Contracts\TaskServiceInterface;
use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\CreateTaskDTO;
use Lightit\Shared\Domain\DataTransferObjects\HealthieWebHookDto;

final readonly class CreateCustomerSupportTaskAction
{
    public function __construct(
        private TaskServiceInterface $taskService,
        private FormServiceInterface $formService,
    ) {
    }

    public function execute(HealthieWebHookDto $dto): void
    {
        $chartNote = $this->formService->getFormAnswerGroupById($dto->resourceId);

        $templateFormId = Config::string('healthie.intake_form.id');
        if ($chartNote->customModuleFormId !== $templateFormId) {
            return;
        }

        $customerSupportId = Config::string('services.healthie.customer_support_user_id');

        $healthieUrl = Config::string('services.healthie.url');

        $taskContent = "New Intake Form Review Required:\n" .
            "Patient: {$chartNote->patient->fullName}\n" .
            "Link: {$healthieUrl}/users/{$chartNote->patient->id}/private_notes/{$chartNote->id}";

        $this->taskService->createTask(new CreateTaskDTO(
            patientId: null,
            content: $taskContent,
            providerId: $customerSupportId,
        ));
    }
}
