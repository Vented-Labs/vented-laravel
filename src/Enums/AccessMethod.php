<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AccessMethod: string
{
    case Password = 'password';
    case Email = 'email';
    case Vented = 'vented';
}
