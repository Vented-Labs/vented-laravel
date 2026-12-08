<?php

declare(strict_types=1);

namespace Vented\Enums;

enum FirewallLevel: string
{
    case Default = 'default';
    case Strict = 'strict';
}
