<?php

declare(strict_types=1);

namespace Vented\Enums;

enum AppOverviewState: string
{
    case NeverDeployed = 'never_deployed';
    case WaitingForPlan = 'waiting_for_plan';
    case Provisioning = 'provisioning';
    case FirstDeployRunning = 'first_deploy_running';
    case Deploying = 'deploying';
    case LiveNoReadings = 'live_no_readings';
    case Live = 'live';
    case Degraded = 'degraded';
    case Critical = 'critical';
    case FailedDeployServing = 'failed_deploy_serving';
    case FailedDown = 'failed_down';
    case Starting = 'starting';
    case Restarting = 'restarting';
    case Updating = 'updating';
    case Stopping = 'stopping';
    case Stopped = 'stopped';
    case Sleeping = 'sleeping';
    case Suspended = 'suspended';
    case Ended = 'ended';
    case Deleting = 'deleting';
    case Deleted = 'deleted';
}
