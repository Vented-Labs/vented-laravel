<?php

declare(strict_types=1);

namespace Vented\Enums;

enum SecurityListView: string
{
    case Vulnerabilities = 'vulnerabilities';
    case Dependencies = 'dependencies';
    case Malware = 'malware';
}
