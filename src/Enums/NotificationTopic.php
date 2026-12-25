<?php

declare(strict_types=1);

namespace Vented\Enums;

enum NotificationTopic: string
{
    case Approvals = 'approvals';
    case Deploys = 'deploys';
    case Security = 'security';
    case Activity = 'activity';
}
