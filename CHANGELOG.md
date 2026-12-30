# Changelog

All notable changes to `vented/vented-laravel` will be documented in this file.

## 0.136.0 - 2026-12-29

- `apiTokens()->rotate()` and its Artisan command give an API token a new value, returned once in `meta`. The old value stops working right away.

## 0.135.0 - 2026-12-24

- `BackupData` gains `status_error`: why a failed backup failed, or null.

## 0.134.0 - 2026-12-24

- `SearchableType` gains the kinds search now finds: services, static sites, stacks, environments, buckets, sending domains, build configurations, cron jobs, certificates, tunnels and firewall rulesets. Earlier versions throw on a search result of a kind they don't know.
- `ProjectHitData` gains `environment_name`, `InvoiceData` gains `project_name`, `ProjectBillingSummaryData` gains `organization_name` and `period_end`, and an open ticket in the support overview gains `ticket_type_label`, `priority_label` and `last_reply_from_you`.

## 0.133.0 - 2026-12-24

- `BindingConflictsData` and `DnsSyncPlanData` gain `fingerprint`, and `DnsSyncPlanItemData` gains `replaces`: every DNS record a change deletes. Send the fingerprint back as `confirmed_records` in `StoreAppBindingData`, `UpdateAppBindingData` or `SyncZoneDnsRecordsData` to delete exactly those.

## 0.132.0 - 2026-12-23

- `AppBindingData`, `AppBindingMeta` and `AppDomainData` gain `alias_of`: the domain Vented serves this name with, as a root domain and its `www` name, or null for a name a person added.

## 0.131.0 - 2026-12-23

- `CertificateData` gains `status`: `ready`, `replacing` while a replacement whose answer got lost is being confirmed, or `needs_upload`.
- Deleting a certificate no longer fails when it can't be deleted everywhere at once. It is gone right away.

## 0.130.0 - 2026-12-23

- Eight reads answer with the single resource Portal sends. They expected a list, so every call threw. `dnsProviderDetect()->list()` and `firewallIpFiltering()->find()` keep their names; the others move to the resource they are about, and so do their commands (`vented:organizations:settings`): `organizations()->settings()`, `apps()->storageSlots()`, `dnsZoneBindings()->conflicts()`, `locationMoves()->preflight()`, `serviceBindings()->outputs()` and `staticSites()->settings()`.
- Removed: `organizationSettings()`, `appStorageSlots()`, `dnsZoneBindingConflicts()`, `locationMovePreflight()`, `serviceBindingOutputs()` and `staticSiteSettings()`, which those six replace.
- `NotificationData` gains `topic` (`NotificationTopic`): approvals, deploys, security or activity. `OverviewShowMeta` gains `environments`.
- Values that were turned into text keep the shape Portal sends: `DnsProviderOption::$permissions`, `DnsSyncPlanData::$counts`, `DnsRecordSchemaField::$default`, `SettingsGroupField::$options`, and `const`, `default`, `group`, `system_default` and `visible_when` of `FormSchemaField`.

## 0.129.0 - 2026-12-23

- New `pushDevices` resource: register a phone for push notifications (`StorePushDeviceData`) and remove it.

## 0.128.0 - 2026-12-22

- `ZoneProviderMeta` gains `serving_locked_reason`: why you can't change the domain's DNS provider, SSL mode and Authenticated Origin Pulls, or null when you can.
- Changing a binding's edge proxy answers with `AppBindingProxyMeta`: `warning` says what was left off, such as Authenticated Origin Pulls.

## 0.127.0 - 2026-12-22

- DNS record updates take only the fields to change; `UpdateRecordData` fields are optional.
- Search hits carry `resource_id`, and service backups meta carries the service `status` and `setting_up`.
- Granting an SSH key that is already granted answers 200 with the existing grant.

## 0.126.0 - 2026-12-22

- `StaticSitesIndexMeta` gains `hostnames` (`StaticSiteHostnamesData`): the hostnames each listed static site is served on.

## 0.125.0 - 2026-12-22

- `FormSchemaField` gains `immutable`: marks fields that can only be set at creation and stay read-only afterwards.

## 0.124.0 - 2026-12-22

- `UpdateAccountSettingsData` takes `email` and `name` as optional, so an update sends only the fields you set. `StoreBlockStorageData::$storage_class_id` is nullable and Portal picks the default class when it is null.

## 0.123.0 - 2026-12-19

- Private Networks. `PrivateNetworkResource` shows, updates and disconnects an environment's Private Network (`PrivateNetworkConnectionData`, `UpdatePrivateNetworkData`, `PrivateNetworkShowMeta`). `AppData` gains `edge_features` (`AppEdgeFeaturesData`), `FirewallTargetData`, `AccessTargetData` and `AccessDomainsData` gain `edge_routed` and `edge_unavailable_reason`, and `AppBindingsForAppIndexMeta` gains `private_network_routes`.

## 0.122.0 - 2026-12-19

- `GitFrameworkDetectionData` gains `install_command` and `build_command`: the detected preset's commands for the package manager the repository's lockfile names.

## 0.121.0 - 2026-12-19

- Traffic per app and per environment. `TrafficResource::find()` and `AppsResource::traffic()` return `EnvironmentTrafficData` and `AppTrafficData` (summary, series, domains and top request paths), and `ResourceUsageData` gains `transfer_bytes` and `transfer_breakdown` (`TransferBreakdownItemData`).

## 0.120.0 - 2026-12-18

- `BuildOutputMeta` gains `queued_reason_description` and `error_message`: why a queued build waits and why a failed build stopped.

## 0.119.0 - 2026-12-17

- `FrameworkDetectionResource` and the `vented:framework-detection:show` command detect a public or linked repository's framework. `StoreAppBindingData` gains `add_router`.

## 0.118.0 - 2026-12-16

- Static sites in the overviews. `OverviewShowMetaStats` gains `static_sites`, `OverviewShowMeta` gains `static_sites`, `DeploysIndexMeta` gains `site_deployments` (`RecentSiteDeploymentData`), and `StaticSiteShowMeta` gains `hostnames`.

## 0.117.0 - 2026-12-16

- `PublishedSiteFileData::$content` is nullable, so an empty file can be published.

## 0.116.0 - 2026-12-16

- Publish a small static site from its files in one request. `PublishSiteFilesData` and `PublishedSiteFileData` describe the files, and `PublishedSiteMeta` returns the site address.

## 0.114.0 - 2026-12-15

- PHP Protection controls and runtime scoping. `PhpProtectionSummaryData` gains `default_mode`, `follows_default` and `has_other_firewall_overrides`, `AppSecurityMeta` gains `can_update_firewall` and `php_protection_modes`, and `FirewallTargetData` gains `supports_php_protection`.

## 0.113.0 - 2026-12-15

- Create dedicated PHP workers from an existing app, inspect background processes and restart individual groups.

## 0.112.0 - 2026-12-15

- Pending account email. `UserOverviewData` and `UserSettingsData` gain nullable `pending_email`.

## 0.111.0 - 2026-12-15

- Support access is browser-only. `SupportTicketAccessResource` and the `vented:support-ticket-access:create` and `:delete` commands are gone, and opening a ticket with `allow_support_access` answers 403 to a token.

## 0.110.0 - 2026-12-14

- Plan gate labels. New `PlanCatalogGateData` carries `label`, `plans` and per-tier `labels`, and `PlanCatalogData` gains `gates`.

## 0.109.0 - 2026-12-14

- Ticket priority. `StoreTicketData` gains an optional `priority` (`SupportTicketPriority`: `low`, `normal`, `high`, `urgent`; default `normal`), `TicketData` gains `priority` and `priority_label`, and `TicketsCreateMetaFormOptions` gains `priorities`.

## 0.108.0 - 2026-12-14

- `BindingsViewer` gains `ready`, false while a service is still being set up and its bound apps have no credentials yet.

## 0.106.0 - 2026-12-12

- Project activity. `ActivityResource::list` reads what AI agents changed, or asked to change, in a project, with `filter[window|environment|include_reads]` and `page[number|size]`. New `ActivityEntryData`, `ActivitySubjectData` and `ActivityIndexMeta`, and the `ActorKind` enum.

## 0.103.0 - 2026-12-12

- Direct file transfers. New `FileUploadMeta` and `FileDirectUploadMeta` describe the presigned part URLs a file upload offers for direct object-storage transfers. `StoreFileUploadData` and `UpdateFileUploadData` gain an optional `if_match`, so an upload only starts or completes while the target is unchanged.

## 0.102.0 - 2026-12-12

- Code storage sizing. `BlockStoragesResource` gains `update` (`UpdateBlockStorageData`, grow only). `BuildConfigData`, `StoreBuildConfigData` and `UpdateBuildConfigData` gain `clean_node_modules`, and `builds_to_keep` defaults to 3. `BlockStorageShowMeta` gains `can_grow`, and `BlockStorageStatistics` gains `severity` and `breakdown` (`BlockStorageUsageBreakdown`).

## 0.101.0 - 2026-12-11

- `BuildConfigData`, `StoreBuildConfigData`, `UpdateBuildConfigData` and `BuildPresetOption` gain `shared_directories`: folders made inside the shared paths on every build and deploy.

## 0.100.0 - 2026-12-11

- Security posture. `SecurityResource` (`show`, `refresh`) and `AppSecurityResource` (`show`, `refresh`, `quarantine`, `restore`, `notMalware`) read a project's or app's dependencies, vulnerabilities, virtual patch coverage and malware findings, with `view`, `filter[search|status|ecosystem]`, `sort` and `page`; both refreshes answer 202 with no body. New `ProjectSecurityData`, `AppDependencyData`, `AppVulnerabilityData` (with `severity_status`, `firewall_mode`, `firewall_status` and `attributions`: each advisory's copyright notices, to show verbatim beside it), `SecuritySummaryData` and `ProjectSecurityMeta`; `AppSecurityData` gains the same list fields and `open_malware_count`.

## 0.97.0 - 2026-12-11

- DNS and edge providers. `DnsZonesResource` gains `detectProvider`, `providerSyncPlan`, `syncProvider`, `edgeSettings`, `updateEdgeSettings`, `updateAuthenticatedOriginPulls`, `updateCachePurgeOnDeploy`, `purgeCache`, `installOriginCertificate`, `bindingConflicts` and `updateBindingProxy`; `CertificatesResource` gains `rotate`; `OrganizationsResource` gains `dnsProviders`, `connectDnsProvider`, `verifyDnsProvider`, `shareDnsProvider` and `disconnectDnsProvider`. `DnsZoneData` replaces `services` with `dns_mode` (`DnsManagementMode`) and linked provider status, `DnsZoneBindingData` gains `proxy_mode` (`ProxyMode`), and `CertificateData` gains `provider`, `managed_by_provider` and `can_rotate`.

## 0.96.0 - 2026-12-10

- `DeployData` gains `environment` (`PortfolioEnvironmentRef`), whose `slug` is the environment segment of the deploy's URLs. `ProjectsHomeMeta` gains `mcp_server_url` and `agent_clients`.

## 0.95.0 - 2026-12-10

- App overview. `AppShowMeta` gains `state` (`AppOverviewStateData` with `AppOverviewActionData`), `serving` (`AppServingData`), `deploy_history` (`AppDeployRunData`), `deploy_stats` (`AppDeployStatsData`), `readiness` (`AppReadinessStepData`) and `domains` (`AppDomainData` with `AppDomainRecordData`). New enums `AppOverviewState`, `AppOverviewAction`, `AppReadinessStep` and `AppReadinessStepState`.

## 0.94.0 - 2026-12-09

- Cross-region environment moves. `EnvironmentsResource` gains `preflightLocationMove`, `startLocationMove` and `cancelLocationMove`, backed by `EnvironmentMoveData`, `EnvironmentMovePreflightData`, `RequestEnvironmentMoveData`, `EnvironmentMoveStatus` and `ProjectRegionMoveMeta` on `SettingsShowMeta` and `EnvironmentData`.

## 0.93.0 - 2026-12-09

- `GitRepositoryData` gains `builds` (`GitRepositoryBuildData`): the build configurations in the environment that build the repository, each with its branch. `GitRepositoriesIndexMeta` gains `build_configs_url`.

## 0.92.0 - 2026-12-09

- `AgentApprovalData` gains `steps`: the changes a plan approval makes, one entry per step.

## 0.91.0 - 2026-12-08

- Access. A project's access resource (`AccessResource`: show, update with `UpdateAccessData`, `UpdateAccessTargetData` and `UpdateAccessPolicyData`, sign-ins list, and sign everyone out) as `AccessData` with `AccessTargetData`, `AccessPolicyData`, `AccessSignInData`, `AccessShowMeta`, `AccessFormOptions` and `AccessDomainsData`. New enums `AccessMethod`, `AccessStatus` and `AccessTargetType`, each operation with its command.
- `AppBindingsForAppIndexMeta` gains `access` (`AccessDomainsData`) for the app and static-site Domains pages.

## 0.90.0 - 2026-12-08

- Firewall. A project's firewall resource (show, update with `UpdateFirewallData`, `UpdateFirewallTargetData` and `UpdateFirewallPolicyData`) as `FirewallData`: the default policy, each app's and site's `FirewallTargetData`, the shared allow and deny lists, counts (`FirewallCountsData`, `FirewallCategoryCountData`, `FirewallRuleCountData`) and `FirewallShowMeta` with `FirewallFormOptions`. Custom rulesets (list, create with `StoreFirewallRulesetData`, show, update with `UpdateFirewallRulesetData`, delete) as `FirewallRulesetData` with `FirewallRuleData`, `FirewallRuleConditionData`, `FirewallRuleMatchData`, `FirewallRulesetUseData`, `FirewallRulesetsMeta` and `FirewallRulesetShowMeta`; rule checks (`CheckFirewallRulesData` → `FirewallRuleCheckData`, `FirewallRuleProblemData`); and the IP Filtering page. New enums `FirewallMode`, `FirewallLevel` and `FirewallTargetType`, each operation with its command.
- `AppConfigurationMeta` and `ServiceConfigurationMeta` gain `firewall` (`FirewallCardData`); `StackDefinitionData` gains `firewall_ruleset` (the stack's suggested ruleset), `ManagedStackShowMeta` gains `firewall` (`StackFirewallData`), and `StoreManagedStackData` gains `apply_firewall`.
- App logs: `AppLogsIndexMeta` gains `counts` (`AppLogCounts`), `activity` (`AppLogActivityBucket`) and `until`; events carry `source` (`AppOutputSource`). The logs operation takes `filter[source]`, `filter[search]` and `filter[until]` instead of a page number.
- App environment: `AppEnvironmentVariableData` gains the request-only `secret`, which moves a typed value into a new environment secret and links it; `AppEnvironmentMeta` gains `can_create_secrets` and `create_secrets_reason`.
- Storage: an app version's `mount_defaults` is replaced by `slots` (`AppMountSlotData`), and `form_options.storages` by `volumes` (`AppStorageVolumeOption`) with `disk` (`ProjectDiskData`); the Configuration page's form options no longer carry storages. Block volumes gain `holds`, `uses` and `erase`, apps can request a `new_volume`, and new operations list a draft's storage slots and erase a detached volume.

## 0.89.0 - 2026-12-08

- Git connection options. `GitConnectionOption` gains `manage_url`: where the account's owner chooses which repositories Vented can see, null when the provider has no such page.

## 0.88.0 - 2026-12-08

- App slots. `AppsIndexMeta` gains `capacity` (`ResourceUsageMetricData`): apps and counted services across the project against its plan's slots, null without a settled plan.

## 0.87.0 - 2026-12-08

- Linked repositories. A project's linked repositories resource (list, link) with `GitRepositoryData`, `GitRepositoriesIndexMeta` and `StoreGitRepositoryData`. `StoreBuildConfigData` and `UpdateBuildConfigData` gain `git_repository_id`, for building a repository a person linked to the project.

## 0.86.0 - 2026-12-07

- AI agent connections. `AiAgentConnectionData` gains `all_projects`, for a connection that reaches every project in the organization, and `reconnect_for_new_tools`.

## 0.85.0 - 2026-12-07

- Static Sites. The static sites resources (list, create, show, update, delete, deployments, settings and domains) with `StaticSitesIndexMeta`, `StaticSiteShowMeta`, `StaticSiteDeploymentsMeta`, `SiteDeploymentData` and `UpdateStaticSiteData`, and the content operations a build uses to publish: grants (`StoreSiteContentGrantData`, `SiteContentGrantData`) and deployments (`StoreSiteDeploymentData`). `BuildConfigData` gains `site_id` and `publish_directory` for the `static_site` deploy type, `BuildPresetOption` gains `publish_directory`, and `ServiceLiveData` gains `records` (`ServiceRecordsData`).
- Custom Error Pages. A project's error pages resource (show, update with `UpdateErrorPagesData`) as `ErrorPagesData`: each kind's `ErrorPageData` (mode, heading, message, logo, accent, custom HTML) and `replace_app_errors`, with `ErrorPagesShowMeta`.

## 0.84.0 - 2026-12-06

- All Apps. New `Vented::accountApps()->list()` and `vented:account-apps:list` command: the apps of every project the caller can open, in every environment, as `PortfolioAppData` (with `PortfolioProjectRef`, `PortfolioEnvironmentRef`, `PortfolioDeployRef` and `PortfolioSiblingRef`) and `PortfolioIndexMeta`. Filter with `filter[search]`, `filter[environment]`, `filter[status]` and `filter[tag]`; sort by `project`, `name` or `updated_at`.

## 0.83.0 - 2026-12-06

- Two-Way Git Sync. `BuildConfigData` gains `git_sync`. New `GitSyncData` (status, heads, `ahead`, review files, conflict paths, profile and `GitSyncWarningData` warnings) with `GitSyncShowMeta`, and the resources `buildConfigGitSync()` (show, update with `UpdateGitSyncData`), `buildConfigGitSyncPushes()`, `buildConfigGitSyncResets()` and `buildConfigGitSyncResolutions()` (`StoreGitSyncResolutionData`), each with its command.

## 0.82.0 - 2026-12-06

- `AppInstallableOption` gains the software catalog: `section` (new `AppCatalogSection`: id, name, description and order), `tags`, `keywords` and `installed_count`, how many of the option the environment already runs.

## 0.81.0 - 2026-12-04

- `GitConnectionsMeta` gains `providers` (new `GitConnectProviderOption`): each git provider this environment can connect, with how it connects (`connect`) and where to start (`url`).

## 0.80.0 - 2026-12-03

- Free Vented Subdomains. `DnsZoneData` gains `type` (new `DomainType` enum: `custom`, `vented_subdomain`), `DnsZonesIndexMetaFormOptions` gains `types` (new `DnsZoneTypeOption`: each type's services, locked and unavailable services, parent domains and why the project can't add one now) and `AppBindingsForAppIndexMetaFormOptions` gains `auto_tls_zones`. `StoreZoneData` gains an optional `type`, `custom` when left out. New `vented:dns-subdomains:list` command, `Vented::dnsSubdomains()->list()` (pass `['label' => ...]` as the query) and `DnsSubdomainData` to check a name's availability under every parent.

## 0.79.0 - 2026-12-03

- `AppTerminalMeta` gains `ssh` (new `AppTerminalSsh`, with `AppTerminalSshHostKey` and `AppTerminalSshKey`): the SSH host, port and username for an app, the host keys to expect and the caller's keys that reach it. `SshKeyData` gains `fingerprint`, and `ProjectSshKeysIndexMetaMemberKey` gains `fingerprint` and `grantable`. **Breaking:** `EnvironmentSshKeyData::$status` is now a `StatusData` instead of a string, with the failure text in the new `status_error`.

## 0.78.0 - 2026-12-03

- `BindingData` gains `credentials_scope` (new `CredentialsScope` enum) and `refusals` (new `BindingRefusalsData`): where a binding's credentials work, and how often they were refused from anywhere else. `BindingsViewer` gains `credentials_scope` and `BindingsIndexMeta` gains `can_update`. `ServiceMeterUsageData` gains `state`, `ServiceOutputData` gains `variable`, `ServiceShowMeta` gains `credentials_scope` and `backups`, and `ServiceBackupsMeta` gains `policy` (new `ServiceBackupPolicy`).

## 0.77.0 - 2026-12-02

- `ProjectBillingData` gains `beta_plan`, the plan a project runs on through beta access with no subscription behind it.

## 0.76.0 - 2026-12-02

- New `projects:services:restore` command, `ServicesResource::restore()` and `RestoreServiceData` to restore a service from one of the backups it keeps. New `ServiceBackupData`; `ServiceBackupsMeta` gains `keeps_backups`, `restore_points` and `can_restore`, and its `service` gains `id`. `ServiceShowMeta` gains `usage`, the service's own level of each meter it is capped on per resource, such as a database's size.

## 0.75.0 - 2026-12-02

- `GettingStartedData` gains `launch` (`GettingStartedLaunchData`): the first running app, its page and domain, and the steps to set up next. `GettingStartedStepData` gains `status`, set while a step is under way or has failed.

## 0.74.0 - 2026-12-01

- `UpdateOnboardingData` gains `start`, the first-run door (`OnboardingStart`: `fresh`, `move`, `code`, `agent`, `custom`, `api`). Sending it fills `experience` and `goal`, which become optional. `GettingStartedData` returns the saved `start`.

## 0.73.0 - 2026-11-30

- `AppShowMeta` gains the app overview: `health` (a status) with `health_reason` and `health_history` (`AppHealthPointData`), `live_deploy` and `recent_deploys`, `activity` (`AppActivityData`) with `activity_available`, `bindings`, `cron_jobs` (`CronJobData`, with `CronJobCommandType` and `RuntimeRef`) and `next_cron` (`AppNextCronData`).

## 0.72.0 - 2026-11-30

- `AppData` gains `configuration_state`, a status saying whether the app runs its current secrets, variables and settings or needs a restart to pick up a change.
- `AppConfigurationMeta` gains `secret_updated_at`, when each write-only setting was last set; the setting's value is never returned.
- `ServiceOutputData.value` is null for a generated credential, which is revealed only through the reveal endpoints.
- New `GitRepositoryHostKeyResource` and the `vented:git-repository-host-key:trust` command, to trust a repository's new SSH host key.
- `DeploysResource::cancel()` and the `vented:deploys:cancel` command stop a deploy that hasn't finished (`UpdateDeployData` with `status: cancelled`); `DeployData` and `BuildDeployRef` gain `can_cancel`.
- New `BuildOutputResource` and the `vented:build-output:list` command read what a build wrote (`BuildLogLineData`, with `BuildOutputMeta` saying whether more can arrive).
- `StoreDeployData` gains `rollback_of`, an earlier build to put back live; a grouped configuration takes its whole group back. `DeployTriggerType` gains `rollback`, and `BuildData` gains `can_roll_back`, `roll_back_reason` and `rollback_targets` (`RollbackTargetData`).
- `BuildData` and `DeployBuildRef` gain `queued_reason` (a status) with `queued_reason_description`, `error` and `error_message`, `pruned_at` and `rollback_of`.
- Build configurations and their presets gain `shared_paths`; `AppShowMeta` gains `waiting_for_code`; `FileCapabilitiesData` gains `read_only_paths` (`ReadOnlyPathData`).
- Git connections gain `credential_expires_at`, `expires_soon` and `repository_url`, connection options gain `receives_pushes` and `repository_url`, `GitConnectionsMeta` gains `gitlab_self_managed_url` and `git_server_url`, and `GitProvider` gains `gitlab_self` and `git` for a self-managed GitLab and a repository on any git server.
- `TunnelAgentSetupData` replaces `token` with `token_ref`: the tunnel server token is sealed and never returned. The `vented tunnel` agent reveals it to a key of its own through the tunnel server reveals each time it starts a tunnel's client.

## 0.71.0 - 2026-11-29

- `DnsStatusEntry` gains `method`, the check that confirmed a record: `dns`, or `http` for a bound hostname behind a proxy or CDN whose CNAME DNS cannot see.

## 0.70.0 - 2026-11-29

- Resources gain ready-to-show labels and status objects next to the values they describe: `two_factor_status` on members, `UserTwoFactorData` and `ProjectsHomeMeta`; `payment_method_status` on the billing overviews; `role_label` on organizations, members and invites; `type_label` on environments; `access_label` on buckets and tunnels; `dns_provider_label` on zones; `trigger_type_label` and `outcome_tone` on deploys; `display_status` on invoices; `status` on invites, tunnel availability and sign-in providers; `record_status` on DNS checks; `message` and `message_tone` on billing operations; `ticket_type_label` and `project_name` on tickets. A locked dashboard project's `status` is now `two_factor_required` instead of null.

## 0.69.0 - 2026-11-28

- New `TelemetryRequests`, `TelemetryRequestPoint` and `TelemetryRequestDomain` for request counts: `ResourceTelemetry` gains `requests` (the last hour, a four-hour history in five-minute buckets and a per-domain breakdown), the project overview's usage gains `requests`, and the app and zone domain lists carry each domain's requests in the last hour in `meta.requests`.
- Apps of an environment that is asleep report the status `sleeping`; the environment and the app overview's meta gain `asleep_since`.
- `PlanLimitsData` gains `idle_minutes`, the plan's idle threshold before an environment sleeps (`0` = never).

## 0.68.0 - 2026-11-26

- `AccountTwoFactorMeta` gains `confirm_with`, the proof a change to the two-factor setup asks for, and `AccountTwoFactorMetaTrustedDevice` gains `current`, whether the device is the browser asking.

## 0.67.0 - 2026-11-26

- New `AccountSettingsMeta`, `SignInMethodsMeta` and `SignInMethodsMetaProvider` for the settings document's `meta.sign_in_methods`: whether the account has a password, what changing a sign-in method asks for, and which providers are connected.

## 0.66.0 - 2026-11-24

- New `projects:build-configs:builds:index` command and `BuildConfigBuildsResource` for a build configuration's builds, paginated. `BuildConfigShowMeta` gains `builds_count`, and its `builds` now holds the ten latest.

## 0.65.0 - 2026-11-24

- `TunnelData` gains `tls` (`BindingTlsData`, null for a private tunnel), a public tunnel's certificate status, and `setup_revision`, which changes whenever the agent must read the tunnel's setup again.
- `TunnelAgentSetupData` gains `access`, `hostnames` and `setup_revision`; a public tunnel connects through the environment's tunnel server like a private one.
- Removed: `TunnelPublicAgentSetupData`. `TunnelsResource::publicAgentSetup()` and `vented:tunnels:public-agent-setup` become `tunnelAgentSetup()` and `vented:tunnels:tunnel-agent-setup`, answering `TunnelAgentSetupData` for either kind.

## 0.64.0 - 2026-11-24

- `DeployTriggerData.config` is a `DeployTriggerConfigData` (`branch`, `paths`, `cron_expression`) instead of an array, and is always present.

## 0.63.0 - 2026-11-24

- `AppLogsIndexMeta` gains `app_id` and `live_available`, whether the app's output can be followed live on its Logs tab.

## 0.62.0 - 2026-11-24

- `BuildStepData` gains `tone`, the same `StatusTone` a build's status uses.

## 0.61.0 - 2026-11-24

- `DeveloperOverviewData` drops `git_integration_count` and `integration_count`; read `git_connection_count`.

## 0.60.0 - 2026-11-23

- `GitConnectionsMeta` gains `bitbucket_connect_url` for connecting Bitbucket Cloud.

## 0.59.0 - 2026-11-23

- Removed: `IntegrationsResource` and the `projects:integrations:*` commands, with `IntegrationData`, `IntegrationRef` and `IntegrationType`. Portal's project integrations were a pasted token nothing used; git connects through the organization's git connections. `BuildConfigData`, `DeployData` and `DeployTriggerData` lose `integration`, build configuration requests lose `integration_id`, and `DeveloperOverviewData` gains `git_connection_count`.

## 0.58.0 - 2026-11-23

- `PlanCatalogTierData` gains `limits` (`PlanLimitsData`): each plan's CPU, memory, disk, transfer, apps, environments, tunnels, daily emails and backup ceiling as numbers, so nothing parses the display copy in `resources`.

## 0.57.0 - 2026-11-23

- `GitConnectionData` gains `connect_mode` (the new `GitConnectMode` enum) and `failing_hooks`, and `GitConnectionsMeta` gains `gitlab_connect_url` for connecting GitLab.com.

## 0.56.0 - 2026-11-23

- `GitConnectionsResource::framework()` detects the framework of a repository a git connection shared with the project reaches (`GitFrameworkDetectionData.preset`). `BuildPreset` gains `nextjs` and `nuxt`, and `BuildPresetOption` gains `icon`.

## 0.55.0 - 2026-11-23

- `OrganizationGitConnectionsResource::list()` lists an organization's git connections (`GitConnectionData`, `GitConnectionsMeta`); sharing and disconnecting stay in the browser. `GitConnectionOption` gains `authorize_url`.

## 0.54.0 - 2026-11-23

- Build configurations can pick their repository through a git connection shared with the project: `GitConnectionRepositoriesResource` and `GitConnectionBranchesResource` list what a connection reaches (`GitRemoteRepositoryData`, `GitRemoteBranchData`, `GitBrowseMeta.next_cursor`), `StoreBuildConfigData` and `UpdateBuildConfigData` take `git_connection_id` and `repository_id` (and `repository` becomes optional), `BuildConfigData` gains `git_repository` (`GitRepositoryRef`) and `BuildConfigFormOptions` gains `git_connections` (`GitConnectionOption`, with the provider mark in `icon`).

## 0.53.0 - 2026-11-20

- Phones can approve agent requests: `ApprovalDevicesResource` enrolls a phone's public key (`StoreApprovalDeviceData`, returning the code to show in `ApprovalDeviceStoreMeta.confirmation_code`), shows it (`ApprovalDeviceData`, with `confirm_url` until its owner confirms it in the browser) and removes it, and `ApprovalDeviceDecisionsResource::create()` sends a signed decision (`ApprovalDecisionData`). `AiAgentsIndexMeta` gains `devices`.

## 0.52.0 - 2026-11-20

- `AiAgentsResource::list()` lists the AI agents connected over MCP (`AiAgentConnectionData`), with the approval requests waiting in `AiAgentsIndexMeta.approvals`, each carrying the `url` to decide it in the browser.

## 0.51.0 - 2026-11-20

- `ProjectsHomeMeta` gains `ai_agents`, the number of AI agents the person has connected over MCP.

## 0.50.0 - 2026-11-19

- Backup settings are now storage settings: `StorageSettingsResource` reads and updates `…/storage-settings` (`StorageSettingsData`, `StorageSettingsShowMeta`, `UpdateStorageSettingsData`) with the `vented:storage-settings:show` and `vented:storage-settings:update` commands. `BackupSettingsResource`, its data classes and commands are removed.

## 0.49.0 - 2026-11-19

- Sending domains show what they sent: the domain's logs endpoint lists its emails (`EmailMessageData`: subject, recipients, the app that sent it as `EmailMessageAppData`, time and a status of sent, retrying, failed or refused) with `EmailLogsIndexMeta` (windows, statuses, bound apps, availability and retention), and `SendingDomainShowMeta.activity` (`EmailActivityData`, `EmailActivityDayData`, `EmailActivityAppData`) sums up the last two weeks.

## 0.48.0 - 2026-11-18

- API tokens can be limited to one organization and, inside it, to some projects and environments: `StoreApiTokenData` and `UpdateApiTokenData` take `organization_id`, `project_ids` and `environment_ids`, `ApiTokenData` returns them, and `ApiTokensIndexMeta.reachable` lists what a token can be limited to (`ApiTokenReachableOrganizationData`, `ApiTokenReachableProjectData`). `UpdateApiTokenData.abilities` is optional; leaving it out keeps the token's permissions.

## 0.47.0 - 2026-11-18

- `ApiTokensResource::current()` returns the token making the request (`ApiTokenData`). Every token can read itself, whatever permissions it holds.

## 0.46.0 - 2026-11-18

- Build configurations: `BuildConfigsResource` lists, creates, shows, updates and deletes them (`BuildConfigData`: repository, branch, root directory, `DeployType`, `BuildConfigStorage`, commands, group and latest build), with `BuildConfigsIndexMeta` (form options, presets and groups) and `BuildConfigShowMeta` (latest builds as `BuildData`, the live build, and the `DeployTargetOption` a deploy from it uses).
- Triggers move under build configurations: `BuildConfigTriggersResource` with `StoreBuildTriggerData` / `UpdateBuildTriggerData` (git push branch and watch paths, webhook, schedule). The environment-level deploy-trigger commands and resource are removed, and `DeployTriggerData` names its `build_config` instead of an app.
- `BuildGroupsResource` creates, updates and deletes groups (`BuildGroupData`); a group's builds switch traffic together, only when all of them pass.
- `DeployData.app` is nullable and `DeployData` gains `build_config`, `build_group`, `builds` (`DeployBuildRef` with `BuildStepData` steps) and `outcome`. `StoreDeployData` takes one of `build_group_id`, `build_config_id` or `app_id`. `DeploysIndexMetaFormOptions` lists `targets` instead of `runtimes`.
- The app deploy endpoint (`AppDeployResource`) returns the build configurations that deploy into the app.

## 0.45.0 - 2026-11-18

- Added `LiveSubscriptionData` (`event`, `channels`): Portal's reads name the private channels they follow in `meta.realtime`, for clients that keep a page current over the websocket.

## 0.44.0 - 2026-11-18

- Apps without an HTTP probe of their own (PHP-FPM, or HTTP behind an exec probe) get domains through the project's Vented Router: `AppBindingsForAppIndexMeta` gains `routing` (`AppDomainRoutingMeta`: the environment's Router, or the component to add when it has none).
- `AppConfigurationMeta` gains `option_providers`, the choices for fields that name another resource, and `origins`, a Router's approved URLs. `UpdateAppData` takes `origins`.

## 0.43.0 - 2026-11-18

- `DomainService` gains `Email` again: a zone lists `email` while the project sends from its domain, and adding or removing it on a zone adds or removes that domain's sending domain in the production environment.

## 0.42.0 - 2026-11-18

- `ServiceData` and `ServiceCatalogEntry` drop `beta`: no service is labelled Beta.

## 0.41.0 - 2026-11-17

- Domain bindings carry TLS: `AppBindingData` gains `tls_mode` (`TlsMode`: AutoTLS or Custom Certificate), `certificate` (`CertificateRef`) and `tls` (`BindingTlsData`: status, reason, expiry, issuer and the actions it allows). Store and update requests take `tls_mode` and `certificate_id`, and `UpdateBindingTlsData` changes or retries one binding's TLS.
- Project certificates (`CertificateData`, with the parsed common name, organisations, issuer, serial number, signature algorithm, key size, `chain` of `CertificateChainEntry` and `expiry_tone`) can be listed, uploaded with `StoreCertificateData` (the private key is sent once and never returned), shown with `CertificateShowMeta` (the domains each covers, as `CertificateDomainData`), renamed or replaced with `UpdateCertificateData`, deleted, and installed on or removed from a binding.
- DNS record writes return `DnsRecordWriteMeta` with `warnings`, such as a CAA set that blocks AutoTLS for bound hostnames.
- Public tunnels: `TunnelData` gains `hostnames`, the tunnel availability reasons gain `gateway`, and a public tunnel's agent setup (`TunnelPublicAgentSetupData`) names the shared gateway.

## 0.40.0 - 2026-11-15

- Added `buckets()` to list, create, read and delete Vented Object Storage buckets (`list`, `create` with `StoreServiceData`, `find`, `delete`) and `bucketAccess()->list()` for a bucket's bindings, with `BucketsIndexMeta` and the `vented:buckets:*` commands. Each bucket's endpoint is read through `services()->outputs()`; apps receive keys through bindings.
- `BucketShowMeta` carries a bucket's live state (`ServiceLiveData`) and `rejected`, true when Vented refused the bucket.
- `BindingsViewer` gains `bucket`, true when the listed resource is an Object Storage bucket.

## 0.39.0 - 2026-11-15

- Email Sending: `emailDomains()` lists, adds, shows and removes an environment's sending domains, and `emailDomainAccess()` lists the apps bound to one, with the `vented:email-domains:*` and `vented:email-domain-access:list` commands. `SendingDomainsIndexMeta` and `SendingDomainShowMeta` carry the allowance (`EmailAllowanceData`) and the domain's live state (`ServiceLiveData`: its waiting reason and `ServiceDnsRecordData` records).
- `ProjectBillingData` gains `monthly_email_messages`, the month's pool left; `BindingsViewer` gains `email`.
- `DomainService` drops `Email`: sending domains replace the zone's Email Sending service.

## 0.38.0 - 2026-11-15

- API tokens carry permissions and expire. `StoreApiTokenData` takes `abilities` (permission names such as `apps:write`; write and delete include read) and `expires_at` (at most two years out); `ApiTokenData` gains `expires_at` and `status`. `ApiTokensIndexMeta` lists every grantable permission (`permission_groups` of `ApiTokenScopeGroupData`, `ApiTokenScopeData` and `ApiTokenPermissionData`) and the expiry choices (`ApiTokenExpiryData`). `apiTokens()->update()` and `vented:api-tokens:update` replace a token's permissions with `UpdateApiTokenData`.

## 0.37.0 - 2026-11-15

- `ResourceUsageData` gains `capacity`: apps plus services that take plan capacity (shared databases), against the settled plan plus Extra App/Service add-ons. `PlanCatalogTierData` gains `capacity_max`, the most a plan reaches with those add-ons.

## 0.36.0 - 2026-11-14

- `ResourceUsageData` gains `services`, a `ServiceMeterUsageData` for every managed service meter the plans include: its usage in the current period, or its current level, against the settled allowance.

## 0.35.0 - 2026-11-13

- Account, support, notifications, search and live-event endpoints accept personal access tokens and join the package: `accountSettings()`, `accountSshKeys()`, `accountBilling()`, `accountInvoices()`, `notifications()`, `realtime()`, the support, knowledge-base and search resources, their Data classes and `vented:*` commands. Saved cards and closing an account stay in the browser.

## 0.34.0 - 2026-11-12

- Removed `environments()`, `environmentTransfers()` and `environmentTransferPresets()`, their Data classes and the `vented:environments:*`, `vented:environment-transfers:*` and `vented:environment-transfer-presets:*` commands. Environments are hidden until they return; a project works on its `production` environment.

## 0.33.0 - 2026-11-11

- Flows save in stages. `FlowStepData` gains `stage`, `FlowData` gains `committed_stages`, and `FlowRunData` gains `stage` and `finished`: each `flowRuns()->create()` carries out the next stage, and `next_url` is set once the last one is done.

## 0.32.0 - 2026-11-11

- Added `flows()` to read a guided flow (`find`), save one of its steps (`update` with `UpdateFlowData`) and discard the saved answers (`delete`), and `flowRuns()->create()` to carry a flow out, with `FlowData`, `FlowStepData`, `FlowFieldData` and `FlowRunData` and the `vented:account:flows:*` commands.

## 0.31.0 - 2026-11-11

- Added `appBindings()->rotate()` and `serviceBindings()->rotate()` to rotate a service binding's credentials, with the `vented:app-bindings:rotate` and `vented:service-bindings:rotate` commands.
- Added `services()->outputs()` and `serviceBindingOutputs()->list()` to read a service resource's or binding's connection details, with `ServiceOutputsData`, `ServiceOutputData` and the `vented:services:outputs` and `vented:service-binding-outputs:list` commands.
- `BindingData` gains `variables`, `can_rotate` and `credentials_revision`. `ServiceData` gains `kind`, `kind_name` and `available`, `StoreServiceData` takes `kind`, and `ServiceCatalogEntry` lists each kind with `kind`, `service_name`, `area`, `available` and `reason`.

## 0.29.0 - 2026-11-10

- Added `tunnels()->agentSetup()` and the `vented:tunnels:agent-setup` command, with `TunnelAgentSetupData`: the connect hostname, port and path of an environment's tunnel server, the certificate to trust with the one name it is valid for, and the server's token. It answers 422 until the server runs.

## 0.28.0 - 2026-11-09

- Added `tunnels()` with `list()`, `find()`, `create()`, `stop()`, `start()` and `delete()` for an environment's Vented Tunnels, with `TunnelData`, `StoreTunnelData`, `TunnelsIndexMeta` (availability and allowance), `TunnelStoreMeta` (the agent credential, returned once) and the `vented:tunnels:*` commands.
- `ResourceUsageData` gains `tunnels`, the project's tunnels against its settled allowance.

## 0.27.0 - 2026-11-06

- `PlanCatalogExtraData` gains `key`, `billing_kind`, `resource` and `units`, so an extra can be matched to the billing product a quote buys and to how much one unit adds.
- `ProjectBillingData` gains `purchased_email_messages`, the unused messages left on paid email packs.

## 0.26.0 - 2026-11-05

- Added `projectPins()->create()` and `->delete()` to pin and unpin a project, with `ProjectPinData` and the `vented:project-pins:create` and `vented:project-pins:delete` commands.
- `DashboardProjectData` gains `last_opened_at`, `pin_position` and `pin_url`.

## 0.25.0 - 2026-11-05

- `ManagedStackShowMeta` gains `overview`, a `ManagedStackOverviewData` with the stack's parts (`apps`, `services`, `storages`), their status, usage and problems in `inventory`, and the `recent_deploys` of its apps.

## 0.24.0 - 2026-11-05

- Added `organizations()->transfer()` to offer an organization to another member, and `organizationTransfer()->accept()` and `->cancel()` for them to take it over or for either side to call it off, with `TransferOrganizationData`, `TransferableMember` and `PendingTransferData`.
- Added `organizations()->delete()` for an organization with no projects left. Members leave through `organizationMembers()->delete()` with their own id.
- `OrganizationShowMeta` gains `can_delete`, `can_transfer_ownership`, `can_leave`, `can_accept_transfer`, `can_cancel_transfer`, `pending_transfer` and `transferable_members`.

## 0.23.0 - 2026-11-05

- Added organizations: list and show them, rename them or change their settings, list, update and remove their members, and send or cancel invitations, with `OrganizationData`, `OrganizationMemberData`, `OrganizationInviteData` and their request DTOs.
- Added `organization_name` to `DashboardProjectData`.
- Added `organizations()->create()`, and `project_ids` on `UpdateOrganizationMemberData` and `StoreOrganizationInviteData` to give a member specific projects.

## 0.22.0 - 2026-11-04

- Projects belong to organizations: `ProjectData` gains `organization_id`, and `StoreProjectData` takes an optional `organization_id`, required when you manage more than one organization.
- Removed `projects()->update()`, the `vented:projects:update` command, `UpdateProjectData` and `TransferableMember`: projects no longer have their own owner to transfer.
- `ProjectMemberData` gains `from_organization`, true when the person's access comes from their organization role. `MembersIndexMeta::$is_owner` is now `$can_manage_admins`.
- Removed `can_transfer_ownership` and `transferable_members` from `SettingsShowMetaCapabilities`.

## 0.21.0 - 2026-11-04

- Added `verified` to `DnsZoneData`: whether Platform has seen the zone's TXT challenge or, for Vented DNS, its nameservers. Nothing is served for the zone until it has.

## 0.20.0 - 2026-11-04

- Added the files API for object and block storage: `storageFiles()->find()`, `->update()` (rename or move) and `->download()`, `storageFileTrees()->list()`, `storageFileUploads()` (`create()`, `find()`, `update()`, `delete()`) and `storageFileUploadParts()->update()` for uploads in parts, with their `vented:projects:storages:*` commands.
- Added `FileCapabilitiesData`, `FileTreesIndexMeta`, `FileUploadData`, `StoreFileUploadData`, `UpdateFileData`, `UpdateFileUploadData` and the `FileKind` enum.
- `StoreFileData` gains `source` and `overwrite` for copies; its `kind` is `file`, `directory`, `empty` (an empty file) or `copy`.
- Replaced `FilesIndexMetaCapabilities` with `FileCapabilitiesData` on `FilesIndexMeta::$capabilities`.

## 0.18.0 - 2026-11-02

- Added `network` to `ResourceTelemetry`: bytes per second received and sent, as `TelemetryNetwork` with `TelemetryNetworkPoint` history. App telemetry now reports measured usage with `source` `observed`.
- Replaced `PlanSampleUsageData` and `PlanSampleMetricData` with `ResourceUsageData` and `ResourceUsageMetricData`: measured usage against the plan's allowances, where `used` and `limit` may be null. `PlanData::$sample_usage` is now `$resource_usage`, and `OverviewShowMeta::$usage` uses the new type.
- Removed `requests` and `uptime` from `OverviewShowMeta`.
- Removed `telemetry` from `ServiceData` and `monitoring` from `ServiceShowMeta`: managed services report no usage.

## 0.17.0 - 2026-11-02

- Added `appLogs()->list()` and the `vented:app-logs:list` command for `projects.apps.logs`: an app's container and initializer output, newest first, as `AppLogLineData`, with `AppLogsIndexMeta` and `AppEventData` for the app's setup events.

## 0.16.0 - 2026-11-01

- Added `plan_name` to `ProjectBillingData`: the plan's display name from the billing catalog, next to `plan_key`.

## 0.15.0 - 2026-11-01

- Added `s3_providers` to `ObjectStorageIndexMetaFormOptions`: the bring-your-own S3 providers a bucket can be linked from, as `S3ProviderOption`.
- Added `s3_provider`, `account` and `path_style` to `StoreObjectStorageData`.

## 0.14.0 - 2026-10-30

- Added `status` to `DnsZoneData`: whether Vented serves the zone and its delegation is in place.
- Added `dns_target` to `AppBindingData` and `AppBindingMeta`: the CNAME target Vented publishes for the hostname.

## 0.13.0 - 2026-10-28

- Removed `facility` from `PlatformLocationData`; a location is now a region that groups one or more datacenters.

## 0.12.0 - 2026-10-26

- Added app desired status, generation, pending-operation fields, and lifecycle operation metadata.
- Start, stop, and restart now require `AppLifecycleData` for the lifecycle request body.
- Added the app terminal resource method, command, and terminal metadata DTOs.

## 0.11.0 - 2026-10-22

- Removed the `Edge` and `R2` cases from `ObjectStorageProvider`; buckets are either `Vented` or `BringYourOwn`.

## 0.10.0 - 2026-10-20

- Added an optional `mark_color` to `StoreProjectData`, typed by the new `ProjectMarkColor` enum.

## 0.9.0 - 2026-10-13

- Replaced the project `plan()` resource and its show, update, and usage commands with project billing resources and commands for quotes, changes, cancellations, payment methods, setup intents, operations, and invoices.
- Removed `PlanResource` and `SelectPlanData`; consumers must migrate plan purchases to the billing quote and change workflow.
- Added billing, credit, bandwidth, subscription, payment, and promotion DTOs, project billing configuration state, plan billing links, and service deletion permissions.

## 0.8.0 - 2026-10-12

- Added getting-started resource methods and commands for onboarding preferences.
- Added dashboard, onboarding, and stack relationship metadata to generated DTOs.

## 0.5.0 - 2026-10-07

- Added generic setup-field retrieval through `apps()->setup()` and `vented:apps:setup`, including Filebeam's sensitive setup token.
- Exposed configured credential paths and write-only form metadata in generated DTOs.

## 0.4.0 - 2026-10-07

- Statuses are a `StatusData` object with value, label, tone and transitional flag; the per-resource status enums are replaced by `StatusTone`.
- Added the allowed app actions, deploy statistics on the deploys listing, and the binding target on DNS zones.
- Added member roles, their two-factor status and the project's member management flag.

## 0.3.0 - 2026-10-05

- Regenerated resource and metadata DTOs for telemetry, locations, plan catalog and usage, and storage capabilities.
- Added DNS redirect status to record read/write DTOs.
- Preserved unavailable object-storage statistics as nullable values.

## 0.2.0 - 2026-08-18

- Added project environment, configuration transfer, and reusable transfer-preset resources.
- Scoped operational resource methods and commands by environment slug.
- Replaced project synchronization fields with the production environment reference.

## 0.1.0 - 2026-07-17

- Initial package runtime, transport, result objects, and Laravel integration.
