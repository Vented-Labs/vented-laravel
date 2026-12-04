<?php

declare(strict_types=1);

namespace Vented\Enums;

enum DomainType: string
{
    case Custom = 'custom';
    case VentedSubdomain = 'vented_subdomain';
}
