<?php

declare(strict_types=1);

namespace Vented\Enums;

enum ErrorPageMode: string
{
    case VentedDefault = 'vented_default';
    case Template = 'template';
    case Custom = 'custom';
}
