<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsAppsSecurityFindingsQuarantineCommand extends GeneratedCommand
{
    protected $signature = 'vented:app-security-findings:quarantine {project : project path parameter} {environment : environment path parameter} {app : app path parameter} {finding : finding path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Quarantine a malware finding';

    protected function operationId(): string
    {
        return 'projects.apps.security.findings.quarantine';
    }
}
