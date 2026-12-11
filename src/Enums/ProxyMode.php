<?php

declare(strict_types=1);

namespace Vented\Enums;

enum ProxyMode: string
{
    case Proxied = 'proxied';
    case DnsOnly = 'dns_only';
    case Unsupported = 'unsupported';
}
