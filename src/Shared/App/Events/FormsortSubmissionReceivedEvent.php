<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Lightit\Shared\Domain\DataTransferObjects\FormsortAnswerDto;

final class FormsortSubmissionReceivedEvent implements ShouldDispatchAfterCommit
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public FormsortAnswerDto $formsortAnswer)
    {
    }
}
