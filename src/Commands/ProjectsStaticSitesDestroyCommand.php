<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsStaticSitesDestroyCommand extends GeneratedCommand
{
    protected $signature = 'vented:static-sites:delete {project : project path parameter} {environment : environment path parameter} {staticSite : staticSite path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response} {--force : Skip destructive operation confirmation}';

    protected $description = 'Delete a static site';

    protected function operationId(): string
    {
        return 'projects.static-sites.destroy';
    }
}
