<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Lightit\Shared\App\Requests\Traits\HasPagination;

final class ListPatientLabsRequest extends FormRequest
{
    use HasPagination;

    public function rules(): array
    {
        return [
            $this->paginationRules(),
        ];
    }
}
