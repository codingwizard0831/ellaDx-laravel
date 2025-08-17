<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Actions;

use Illuminate\Contracts\Notifications\Factory;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\PatientDTO;
use Lightit\Shared\App\Notifications\ErrorNotification;

final readonly class SendErrorMessageAction
{
    public function __construct(
        private Factory $notificationFactory,
    ) {
    }

    public function execute(ErrorDTO $dto): void
    {
        $customerSupportId = Config::string('services.healthie.customer_support_user_id');

        $this->notificationFactory->send(
            new PatientDTO($customerSupportId, '', '', '', '', '', '', null, null),
            new ErrorNotification($dto),
        );
    }
}
