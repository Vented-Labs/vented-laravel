<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsStaticSitesSettingsCommand extends GeneratedCommand
{
    protected $signature = 'vented:static-site-settings:list {project : project path parameter} {environment : environment path parameter} {staticSite : staticSite path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show static site settings';

    protected function operationId(): string
    {
        return 'projects.static-sites.settings';
    }
}
