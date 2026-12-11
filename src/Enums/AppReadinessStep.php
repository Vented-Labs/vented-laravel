<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AppReadinessStep: string
{
    case Created = 'created';
    case Plan = 'plan';
    case Code = 'code';
    case Deploy = 'deploy';
    case Bindings = 'bindings';
    case Domain = 'domain';
}
