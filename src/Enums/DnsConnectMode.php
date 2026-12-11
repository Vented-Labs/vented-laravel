<?php

declare(strict_types=1);

namespace Vented\Enums;

enum DnsConnectMode: string
{
    case ApiToken = 'api_token';
    case Oauth = 'oauth';
}
