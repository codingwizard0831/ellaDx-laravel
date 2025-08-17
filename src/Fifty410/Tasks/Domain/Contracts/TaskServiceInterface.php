<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Tasks\Domain\Contracts;

use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\CreateTaskDTO;
use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\TaskDTO;

interface TaskServiceInterface
{
    public function createTask(CreateTaskDTO $createTaskDTO): TaskDTO;

    public function getTaskById(string $taskId): TaskDTO;

    /**
     * @param array<int, string> $tasksIds
     */
    public function bulkDeleteTasks(array $tasksIds): void;

    public function deleteTaskById(string $taskId): void;
}
