<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum JunctionTestType: string
{
    case Testkit = 'testkit';
    case WalkInTest = 'walk_in_test';
    case AtHomePhlebotomy = 'at_home_phlebotomy';
    case OnSiteCollection = 'on_site_collection';
}
