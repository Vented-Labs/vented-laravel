<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class ProjectsBuildConfigsGitSyncUpdateCommand extends GeneratedCommand
{
    protected $signature = 'vented:build-config-git-sync:update {project : project path parameter} {environment : environment path parameter} {buildConfig : buildConfig path parameter} {--data= : JSON attributes or @path/to/file.json} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Turn Two-Way Git Sync on or off';

    protected function operationId(): string
    {
        return 'projects.build-configs.git-sync.update';
    }
}
