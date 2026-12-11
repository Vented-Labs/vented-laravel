<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsDnsCertificatesRotateCommand extends GeneratedCommand
{
    protected $signature = 'vented:dns-certificates:rotate {project : project path parameter} {certificate : certificate path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Rotate a provider-managed Origin Certificate';

    protected function operationId(): string
    {
        return 'projects.dns.certificates.rotate';
    }
}
