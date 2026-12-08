<?php

declare(strict_types=1);

namespace Vented\Enums;

enum FirewallTargetType: string
{
    case App = 'app';
    case Site = 'site';
}
