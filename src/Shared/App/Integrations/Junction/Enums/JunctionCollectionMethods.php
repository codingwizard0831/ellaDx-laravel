<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Enums;

enum JunctionCollectionMethods: string
{
    case AtHome = 'at_home_phlebotomy';
    case WalkIn = 'walk_in_test';
    case TestKit = 'testkit';
    case OnSiteCollection = 'on_site_collection';
}
