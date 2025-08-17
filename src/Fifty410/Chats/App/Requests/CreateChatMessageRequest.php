<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Lightit\Fifty410\Chats\Domain\DataTransferObjects\CreateChatMessageDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final class CreateChatMessageRequest extends FormRequest
{
    public const MESSAGE = 'message';

    public function rules(): array
    {
        return [
            self::MESSAGE => ['required', 'string', 'max:500'],
        ];
    }

    public function toDto(): CreateChatMessageDto
    {
        /** @var Patient $sender */
        $sender = Auth::guard('api')->user();

        /** @var string $chatId */
        $chatId = $this->route('chatId');

        return new CreateChatMessageDto(
            chatId: $chatId,
            message: $this->string(self::MESSAGE)->toString(),
            senderId: $sender->ehr_id
        );
    }
}
