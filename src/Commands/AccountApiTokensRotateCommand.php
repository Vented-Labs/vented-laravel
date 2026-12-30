<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class AccountApiTokensRotateCommand extends GeneratedCommand
{
    protected $signature = 'vented:api-tokens:rotate {token : token path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'Rotate an API token';

    protected function operationId(): string
    {
        return 'account.api-tokens.rotate';
    }
}
