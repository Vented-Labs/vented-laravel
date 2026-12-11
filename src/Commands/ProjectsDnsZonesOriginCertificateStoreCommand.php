<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsZonesOriginCertificateStoreCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-zone-origin-certificate:create {project : project path parameter} {zone : zone path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Issue and install a provider Origin Certificate';

    protected function operationId(): string
    {
        return 'projects.dns.zones.origin-certificate.store';
    }
}
