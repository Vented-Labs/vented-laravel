<?php

declare(strict_types=1);

namespace Vented\Enums;

enum BuildPreset: string
{
    case Laravel = 'laravel';
    case Statamic = 'statamic';
    case Symfony = 'symfony';
    case WordpressTheme = 'wordpress_theme';
    case Rails = 'rails';
    case Django = 'django';
    case Phoenix = 'phoenix';
    case Nextjs = 'nextjs';
    case Nuxt = 'nuxt';
    case TanstackStart = 'tanstack_start';
    case Node = 'node';
    case StaticSite = 'static_site';
}
