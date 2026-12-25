<?php

declare(strict_types=1);

namespace Vented\Enums;

enum SearchableType: string
{
    case App = 'app';
    case Service = 'service';
    case StaticSite = 'static_site';
    case Stack = 'stack';
    case Zone = 'zone';
    case Environment = 'environment';
    case Storage = 'storage';
    case Bucket = 'bucket';
    case SendingDomain = 'sending_domain';
    case BuildConfig = 'build_config';
    case CronJob = 'cron_job';
    case Certificate = 'certificate';
    case Tunnel = 'tunnel';
    case FirewallRuleset = 'firewall_ruleset';
    case Member = 'member';
    case Ticket = 'ticket';
}
