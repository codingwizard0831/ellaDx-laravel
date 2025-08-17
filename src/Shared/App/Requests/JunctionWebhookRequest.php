<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionWebhookDTO;
use Lightit\Shared\Domain\Enums\JunctionOrderEvents;
use Lightit\Shared\Domain\Factories\JunctionDtoFactory;

/**
 * @phpstan-import-type JunctionWebhookData from JunctionDtoFactory
 */
final class JunctionWebhookRequest extends FormRequest
{
    public const CLIENT_USER_ID = 'client_user_id';

    public const USER_ID = 'user_id';

    public const EVENT_TYPE = 'event_type';

    public const DATA = 'data';

    public function rules(): array
    {
        return [
            self::CLIENT_USER_ID => ['required', 'string'],
            self::USER_ID => ['required', 'string'],
            self::EVENT_TYPE => ['required', Rule::enum(JunctionOrderEvents::class)],
            self::DATA => ['required', 'array'],
        ];
    }

    public function toDto(): JunctionWebhookDTO
    {
        /** @var JunctionWebhookData */
        $data = $this->validated();

        return JunctionDtoFactory::fromWebhookData($data);
    }
}
