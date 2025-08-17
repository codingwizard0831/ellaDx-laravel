<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Lightit\Shared\Domain\DataTransferObjects\FormsortAnswerDto;
use Lightit\Shared\Domain\Enums\FormFlow;

final class HandleFormsortAnswerSubmittedRequest extends FormRequest
{
    public const ANSWERS = 'answers';

    public const RESPONDER_UUID = 'responder_uuid';

    public const FLOW_LABEL = 'flow_label';

    public const VARIANT_LABEL = 'variant_label';

    public const VARIANT_UUID = 'variant_uuid';

    public const FINALIZED = 'finalized';

    public const CREATED_AT = 'created_at';

    public function rules(): array
    {
        return [
            self::ANSWERS => ['required'],
            self::RESPONDER_UUID => ['required', 'string'],
            self::FLOW_LABEL => ['required', 'string'],
            self::VARIANT_LABEL => ['required', 'string'],
            self::VARIANT_UUID => ['required', 'string'],
            self::FINALIZED => ['required', 'boolean'],
            self::CREATED_AT => ['required', 'string'],
        ];
    }

    public function toDto(): FormsortAnswerDto
    {
        /** @var array $data */
        $data = $this->get(self::ANSWERS);
        /** @var Carbon $date */
        $date = $this->date(self::CREATED_AT);

        /** @var FormFlow $flowLabel */
        $flowLabel = $this->enum(self::FLOW_LABEL, FormFlow::class);

        return new FormsortAnswerDto(
            answers: $data,
            responderUuid: $this->string(self::RESPONDER_UUID)->toString(),
            flowLabel: $flowLabel,
            variantLabel: $this->string(self::VARIANT_LABEL)->toString(),
            variantUuid: $this->string(self::VARIANT_UUID)->toString(),
            finalized: $this->boolean(self::FINALIZED),
            createdAt: $date,
        );
    }
}
