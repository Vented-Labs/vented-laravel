<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AppReadinessStepState: string
{
    case Done = 'done';
    case Current = 'current';
    case Waiting = 'waiting';
    case Upcoming = 'upcoming';
    case Failed = 'failed';
}
