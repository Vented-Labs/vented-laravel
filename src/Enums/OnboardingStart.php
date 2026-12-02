<?php

declare(strict_types=1);

namespace Vented\Enums;

enum OnboardingStart: string
{
    case Fresh = 'fresh';
    case Move = 'move';
    case Code = 'code';
    case Agent = 'agent';
    case Custom = 'custom';
    case Api = 'api';
}
