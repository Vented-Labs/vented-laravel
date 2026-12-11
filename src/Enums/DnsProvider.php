<?php

declare(strict_types=1);

namespace Vented\Enums;

enum DnsProvider: string
{
    case Cloudflare = 'cloudflare';
    case Bunny = 'bunny';
}
