<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AppOverviewAction: string
{
    case ConnectRepository = 'connect_repository';
    case Deploy = 'deploy';
    case ViewBuildLog = 'view_build_log';
    case OpenWebsite = 'open_website';
    case AddDomain = 'add_domain';
    case OpenDomains = 'open_domains';
    case OpenBindings = 'open_bindings';
    case Start = 'start';
    case Restart = 'restart';
    case OpenLogs = 'open_logs';
    case OpenStorage = 'open_storage';
    case ResolveBilling = 'resolve_billing';
}
