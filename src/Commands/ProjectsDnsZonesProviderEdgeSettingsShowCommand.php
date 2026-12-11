<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesProviderEdgeSettingsShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-provider-edge-settings:show {project : project path parameter} {zone : zone path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Read edge TLS, security, and cache settings for a linked zone';

    protected function operationId(): string
    {
        return 'projects.dns.zones.provider.edge-settings.show';
    }
}
