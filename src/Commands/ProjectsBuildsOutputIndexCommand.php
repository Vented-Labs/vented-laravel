<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBuildsOutputIndexCommand extends GeneratedCommand
{
    protected $signature = 'vented:build-output:list {project : project path parameter} {environment : environment path parameter} {build : build path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List build output';

    protected function operationId(): string
    {
        return 'projects.builds.output.index';
    }
}
