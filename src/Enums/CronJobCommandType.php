<?php

declare(strict_types=1);

namespace Vented\Enums;

enum CronJobCommandType: string
{
    case Sh = 'sh';
    case Php = 'php';
    case Artisan = 'artisan';
    case Node = 'node';
}
