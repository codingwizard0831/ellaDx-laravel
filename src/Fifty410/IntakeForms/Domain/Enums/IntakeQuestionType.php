<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\Domain\Enums;

enum IntakeQuestionType: string
{
    case Text = 'text';
    case Boolean = 'boolean';
    case SingleSelect = 'single_select';
    case MultiSelect = 'multi_select';
    case File = 'file';
    case Agreement = 'agreement';
}
