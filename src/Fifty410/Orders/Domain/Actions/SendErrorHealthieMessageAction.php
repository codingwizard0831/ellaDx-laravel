<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Actions;

use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Orders\Domain\ErrorMessageTemplate;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\Contracts\HealthieMessageAction;
use Lightit\Shared\App\ChannelNotification\DataTransferObject\HealthieNotificationDTO;
use Lightit\Shared\Domain\Actions\SendAsSystemAdminMessageAction;

/**
 * @phpstan-type DtoStruct array{
 *    customerSupportId: string,
 *    error: ErrorDTO
 * }
 */
final readonly class SendErrorHealthieMessageAction implements HealthieMessageAction
{
    public function __construct(
        private SendAsSystemAdminMessageAction $sendAsSystemAdminMessageAction,
    ) {
    }

    /**
     * @param HealthieNotificationDTO<DtoStruct> $dto
     */
    public function execute(HealthieNotificationDTO $dto): void
    {
        $this->sendAsSystemAdminMessageAction->execute(
            $dto->data['customerSupportId'],
            ErrorMessageTemplate::generate($dto->data['error']),
        );
    }
}
