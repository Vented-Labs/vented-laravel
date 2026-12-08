<?php

declare(strict_types=1);

namespace Vented\Enums;

enum FirewallMode: string
{
    case Block = 'block';
    case Monitor = 'monitor';
    case Off = 'off';
}
