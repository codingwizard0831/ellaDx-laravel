<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Events\Dispatcher;
use Lightit\Shared\App\Events\FormsortSubmissionReceivedEvent;
use Lightit\Shared\Domain\DataTransferObjects\FormsortAnswerDto;
use Throwable;

final readonly class HandleFormsortAnswerSubmitted
{
    public function __construct(private Dispatcher $dispatcher)
    {
    }

    /**
     * @throws Throwable
     */
    public function execute(FormsortAnswerDto $dto): FormsortAnswerDto
    {
        $this->dispatcher->dispatch(new FormsortSubmissionReceivedEvent($dto));

        return $dto;
    }
}
