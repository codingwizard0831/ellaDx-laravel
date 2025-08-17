<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Shared\Domain\Contracts\ChartNoteLockedActionInterface;
use Lightit\Shared\Domain\DataTransferObjects\HealthieWebHookDto;

final readonly class OnCharNoteLockedAction
{
    public function __construct(
        private FormServiceInterface $formService,
    ) {
    }

    public function execute(HealthieWebHookDto $dto): void
    {
        $formAnswerGroup = $this->formService->getFormAnswerGroupById($dto->resourceId);

        Config::string('healthie.provider_review_chart.form_id');

        /**
         * @var ChartNoteLockedActionInterface|null $action
         */
        $action = match ($formAnswerGroup->customModuleFormId) {
            // $providerReviewFormId => $this->sendPaymentLinksAction,
            default => null
        };

        if (! is_null($action)) {
            $action->execute($formAnswerGroup);
        }
    }
}
