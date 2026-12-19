<?php

declare(strict_types=1);

namespace Vented\Enums;

enum ActorKind: string
{
    case Person = 'person';
    case ApiToken = 'api_token';
    case Agent = 'agent';
    case Support = 'support';
    case System = 'system';
}
