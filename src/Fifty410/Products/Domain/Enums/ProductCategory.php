<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Products\Domain\Enums;

enum ProductCategory: string
{
    case AnnualWellnessPanel = 'annual_wellness_panel';
    case ComprehensiveWomensPanel = 'comprehensive_womens_panel';
    case ComprehensiveMensPanel = 'comprehensive_mens_panel';
}
