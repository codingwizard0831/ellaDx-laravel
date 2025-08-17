<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie\Enums;

enum DocumentTypeEnum: string
{
    case UserUpload = 'user_uploads';
    case UploadedByFifty = 'uploaded_by_fifty';
}
