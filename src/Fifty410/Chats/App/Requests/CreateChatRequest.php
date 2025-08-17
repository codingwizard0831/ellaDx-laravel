<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Lightit\Fifty410\Chats\Domain\DataTransferObjects\CreateChatDTO;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final class CreateChatRequest extends FormRequest
{
    public const RECEIVER_ID = 'receiverId';

    public function rules(): array
    {
        return [
            self::RECEIVER_ID => ['required', 'string', 'max:500'],
        ];
    }

    public function toDto(): CreateChatDto
    {
        /** @var Patient $patient */
        $patient = Auth::guard('api')->user();

        return new CreateChatDto(
            senderId: $patient->ehr_id,
            receiverId: $this->string(self::RECEIVER_ID)->toString(),
        );
    }
}
