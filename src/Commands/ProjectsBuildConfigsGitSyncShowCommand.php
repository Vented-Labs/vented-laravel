<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBuildConfigsGitSyncShowCommand extends GeneratedCommand
{
    protected $signature = 'vented:build-config-git-sync:show {project : project path parameter} {environment : environment path parameter} {buildConfig : buildConfig path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Show a build configuration\'s Two-Way Git Sync';

    protected function operationId(): string
    {
        return 'projects.build-configs.git-sync.show';
    }
}
