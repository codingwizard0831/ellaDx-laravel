<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Lightit\Fifty410\Chats\Domain\DataTransferObjects\GetChatMessagesDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\App\Integrations\Healthie\Enums\ChatAvailableSort;

final class GetChatMessagesRequest extends FormRequest
{
    public const PAGE = 'page';

    public const SORT = 'sort';

    public function rules(): array
    {
        return [
            self::PAGE => ['required', 'integer', 'min:0'],
            self::SORT => ['required', 'string', Rule::enum(ChatAvailableSort::class)],
        ];
    }

    public function toDto(): GetChatMessagesDTO
    {
        /** @var Patient $patient */
        $patient = $this->user('api');

        /** @var string $chatId */
        $chatId = $this->route('chatId');

        /** @var ChatAvailableSort $sort */
        $sort = $this->enum(self::SORT, ChatAvailableSort::class);

        return new GetChatMessagesDTO(
            chatId: $chatId,
            page: $this->integer(key: self::PAGE, default: 1),
            sort: $sort,
            patient: $patient,
        );
    }
}
