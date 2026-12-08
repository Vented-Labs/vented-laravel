<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AppOutputSource: string
{
    case App = 'app';
    case Setup = 'setup';
}
