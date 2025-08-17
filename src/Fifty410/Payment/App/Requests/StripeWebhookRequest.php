<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lightit\Shared\Domain\DataTransferObjects\Stripe\StripeObjectDTO;
use Lightit\Shared\Domain\DataTransferObjects\Stripe\StripeWebhookDTO;
use Lightit\Shared\Domain\Enums\StripeEventTypes;

final class StripeWebhookRequest extends FormRequest
{
    public const ID = 'id';

    public const TYPE = 'type';

    public const DATA = 'data';

    public const OBJECT = self::DATA . '.object';

    public const OBJECT_ID = self::OBJECT . '.id';

    public const OBJECT_AMOUNT = self::OBJECT . '.amount';

    public const OBJECT_STATUS = self::OBJECT . '.status';

    public const OBJECT_METADATA = self::OBJECT . '.metadata';

    public function rules(): array
    {
        return [
            self::ID => ['required', 'string'],
            self::TYPE => ['required', 'string'],
            self::DATA => ['required', 'array'],

            self::OBJECT => ['required', 'array'],
            self::OBJECT_ID => ['required', 'string'],
            self::OBJECT_AMOUNT => ['required', 'integer'],
            self::OBJECT_STATUS => ['required', 'string'],
            self::OBJECT_METADATA => ['sometimes', 'array'],
        ];
    }

    public function toDto(): StripeWebhookDTO
    {
        /** @var StripeEventTypes */
        $eventType = $this->enum(self::TYPE, StripeEventTypes::class);

        return new StripeWebhookDTO(
            id: $this->string(self::ID)->toString(),
            type: $eventType,
            object: new StripeObjectDTO(
                id: $this->string(self::OBJECT_ID)->toString(),
                amountInCents: $this->integer(self::OBJECT_AMOUNT),
                status: $this->string(self::OBJECT_STATUS)->toString(),
                metadata: $this->array(self::OBJECT_METADATA),
            ),
        );
    }
}
