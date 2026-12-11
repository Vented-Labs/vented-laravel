<?php

declare(strict_types=1);

namespace Vented\Commands;

use Vented\Console\GeneratedCommand;

final class AccountOrganizationsDnsProvidersIndexCommand extends GeneratedCommand
{
    protected $signature = 'vented:organization-dns-providers:list {organization : organization path parameter} {--query=* : Query parameter in key=value form (repeatable)} {--json : Print the raw JSON response}';

    protected $description = 'List DNS provider connections';

    protected function operationId(): string
    {
        return 'account.organizations.dns-providers.index';
    }
}
