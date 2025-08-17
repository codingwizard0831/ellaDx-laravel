<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lightit\Shared\Domain\DataTransferObjects\HealthieWebHookDto;
use Lightit\Shared\Domain\Enums\HealthieEventType;

abstract class HealthieWebHookRequest extends FormRequest
{
    public const RESOURCE_ID = 'resource_id';

    public const RESOURCE_ID_TYPE = 'resource_id_type';

    public const EVENT = 'event_type';

    public const CHANGED_FIELDS = 'changed_fields';

    abstract protected function expectedEventType(): HealthieEventType;

    public function rules(): array
    {
        return [
            self::RESOURCE_ID => ['required', 'integer'],
            self::RESOURCE_ID_TYPE => ['required', 'string'],
            self::EVENT => ['required', 'in:' . $this->expectedEventType()->value],
            self::CHANGED_FIELDS => ['array'],
        ];
    }

    public function toDto(): HealthieWebHookDto
    {
        /** @var array $changedFields */
        $changedFields = $this->get(self::CHANGED_FIELDS);

        return new HealthieWebHookDto(
            resourceId: $this->string(self::RESOURCE_ID)->toString(),
            resourceIdType: $this->string(self::RESOURCE_ID_TYPE)->toString(),
            eventType: $this->expectedEventType(),
            changedFields: $changedFields,
        );
    }
}
