<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\Variable;
use Lightit\Fifty410\Tasks\Domain\Contracts\TaskServiceInterface;
use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\CreateTaskDTO;
use Lightit\Fifty410\Tasks\Domain\DataTransferObjects\TaskDTO;

/**
 * @phpstan-type HealthieTask array{id: string, client_id: string|null, content: string, user_id: string, complete: bool}
 */
final class EHRTaskService implements TaskServiceInterface
{
    use InteractWithTaskDto;

    public function __construct(
        private HealthieClient $client,
    ) {
    }

    public function createTask(CreateTaskDTO $createTaskDTO): TaskDTO
    {
        $createTaskMutation = (new Mutation('createTask'))
            ->setVariables([new Variable('input', 'createTaskInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('task'))
                        ->setSelectionSet(
                            $this->taskFields(),
                        ),
                ],
            );

        $input = array_filter([
            'content' => $createTaskDTO->content,
            'user_id' => $createTaskDTO->providerId,
            'client_id' => $createTaskDTO->patientId,
        ]);

        $response = $this->client->makeRequest($createTaskMutation, ['input' => $input, ], 'createTask');

        /** @var HealthieTask $task */
        $task = $response['task'];

        return $this->toTaskDto($task);
    }

    public function getTaskById(string $taskId): TaskDTO
    {
        $query = (new Query('task'))
            ->setArguments(['id' => $taskId])
            ->setSelectionSet(
                $this->taskFields(),
            );

        /** @var HealthieTask $task */
        $task = $this->client->makeRequest($query)['task'];

        return $this->toTaskDto($task);
    }

    public function deleteTaskById(string $taskId): void
    {
        $deleteTaskMutation = (new Mutation('deleteTask'))
            ->setVariables([new Variable('input', 'deleteTaskInput', true)])
            ->setArguments(['input' => '$input'])
            ->setSelectionSet(
                [
                    (new Query('task'))
                        ->setSelectionSet(
                            $this->taskFields(),
                        ),
                ],
            );

        $this->client->makeRequest($deleteTaskMutation, ['input' => ['id' => $taskId]], 'deleteTask');
    }

    /**
     * @param array<int, string> $tasksIds
     */
    public function bulkDeleteTasks(array $tasksIds): void
    {
        $mutation = (new Mutation())->setAlias('bulk_delete_tasks');

        $mutations = [];

        $inputsValues = [];

        foreach ($tasksIds as $key => $id) {
            $mutations[] = (new Mutation('deleteTask'))
                ->setVariables([new Variable('input', 'deleteTaskInput', true)])
                ->setArguments(['input' => '$input_' . $id])
                ->setSelectionSet(
                    [
                        (new Query('task'))
                            ->setSelectionSet(
                                $this->taskFields(),
                            ),
                    ],
                )
                ->setAlias("delete_task_{$key}_$id");

            $inputsValues["input_{$id}"] = ['id' => $id];
        }

        $mutation->setVariables(array_map(fn ($id) => new Variable("input_{$id}", 'deleteTaskInput', true), $tasksIds));

        $mutation->setSelectionSet($mutations);

        $this->client->makeRequest($mutation, $inputsValues);
    }
}
