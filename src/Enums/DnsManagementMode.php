<?php

declare(strict_types=1);

namespace Vented\Enums;

enum DnsManagementMode: string
{
    case Custom = 'custom';
    case Vented = 'vented';
    case Cloudflare = 'cloudflare';
    case Bunny = 'bunny';
}
