<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\TaskDTO;

/**
 * @phpstan-import-type HealthieTask from EHRTaskService
 */
trait InteractWithTaskDto
{
    public function taskFields(): array
    {
        return [
            'id',
            'client_id',
            'content',
            'user_id',
            'complete',
        ];
    }

    /** @param  HealthieTask  $data */
    protected function toTaskDto(array $data): TaskDTO
    {
        return new TaskDTO(
            id: $data['id'],
            patientId: $data['client_id'],
            content: $data['content'],
            providerId: $data['user_id'],
            completed: $data['complete'],
        );
    }
}
