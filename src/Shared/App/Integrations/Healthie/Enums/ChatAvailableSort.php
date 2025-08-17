<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie\Enums;

enum ChatAvailableSort: string
{
    case CreatedAtAsc = 'CREATED_AT_ASC';
    case CreatedAtDesc = 'CREATED_AT_DESC';
}
