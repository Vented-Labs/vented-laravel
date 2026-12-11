<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesBindingsProxyUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-binding-proxy:update {project : project path parameter} {zone : zone path parameter} {binding : binding path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Update edge proxy mode for an app binding';

    protected function operationId(): string
    {
        return 'projects.dns.zones.bindings.proxy.update';
    }
}
