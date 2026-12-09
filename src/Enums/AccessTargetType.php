<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AccessTargetType: string
{
    case App = 'app';
    case Site = 'site';
}
