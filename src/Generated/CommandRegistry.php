<?php

declare(strict_types=1);

namespace Vented\Generated;

use Illuminate\Console\Command;
use Vented\Commands\AccountAiAgentsIndexCommand;
use Vented\Commands\AccountApiTokensCurrentCommand;
use Vented\Commands\AccountApiTokensDestroyCommand;
use Vented\Commands\AccountApiTokensIndexCommand;
use Vented\Commands\AccountApiTokensRotateCommand;
use Vented\Commands\AccountApiTokensStoreCommand;
use Vented\Commands\AccountApiTokensUpdateCommand;
use Vented\Commands\AccountApprovalDevicesDecisionsStoreCommand;
use Vented\Commands\AccountApprovalDevicesDestroyCommand;
use Vented\Commands\AccountApprovalDevicesShowCommand;
use Vented\Commands\AccountApprovalDevicesStoreCommand;
use Vented\Commands\AccountAppsIndexCommand;
use Vented\Commands\AccountFlowsDestroyCommand;
use Vented\Commands\AccountFlowsRunsStoreCommand;
use Vented\Commands\AccountFlowsShowCommand;
use Vented\Commands\AccountFlowsUpdateCommand;
use Vented\Commands\AccountGettingStartedShowCommand;
use Vented\Commands\AccountGettingStartedUpdateCommand;
use Vented\Commands\AccountOrganizationsDestroyCommand;
use Vented\Commands\AccountOrganizationsDnsProvidersIndexCommand;
use Vented\Commands\AccountOrganizationsGitConnectionsIndexCommand;
use Vented\Commands\AccountOrganizationsIndexCommand;
use Vented\Commands\AccountOrganizationsInvitationsDestroyCommand;
use Vented\Commands\AccountOrganizationsInvitationsStoreCommand;
use Vented\Commands\AccountOrganizationsMembersDestroyCommand;
use Vented\Commands\AccountOrganizationsMembersIndexCommand;
use Vented\Commands\AccountOrganizationsMembersUpdateCommand;
use Vented\Commands\AccountOrganizationsSettingsCommand;
use Vented\Commands\AccountOrganizationsShowCommand;
use Vented\Commands\AccountOrganizationsStoreCommand;
use Vented\Commands\AccountOrganizationsTransferAcceptCommand;
use Vented\Commands\AccountOrganizationsTransferCancelCommand;
use Vented\Commands\AccountOrganizationsTransferCommand;
use Vented\Commands\AccountOrganizationsUpdateCommand;
use Vented\Commands\AccountOverviewCommand;
use Vented\Commands\AccountPushDevicesDestroyCommand;
use Vented\Commands\AccountPushDevicesStoreCommand;
use Vented\Commands\AccountSettingsShowCommand;
use Vented\Commands\AccountSettingsUpdateCommand;
use Vented\Commands\AccountSshKeysDestroyCommand;
use Vented\Commands\AccountSshKeysIndexCommand;
use Vented\Commands\AccountSshKeysStoreCommand;
use Vented\Commands\AccountTwoFactorShowCommand;
use Vented\Commands\BillingInvoicesDownloadCommand;
use Vented\Commands\BillingInvoicesIndexCommand;
use Vented\Commands\BillingOverviewCommand;
use Vented\Commands\KbSearchIndexCommand;
use Vented\Commands\NotificationsIndexCommand;
use Vented\Commands\NotificationsReadAllCommand;
use Vented\Commands\NotificationsReadCommand;
use Vented\Commands\PlatformLocationsIndexCommand;
use Vented\Commands\ProjectsAccessShowCommand;
use Vented\Commands\ProjectsAccessSignInsIndexCommand;
use Vented\Commands\ProjectsAccessSignOutsStoreCommand;
use Vented\Commands\ProjectsAccessUpdateCommand;
use Vented\Commands\ProjectsActivityIndexCommand;
use Vented\Commands\ProjectsAppsActionRunsDestroyCommand;
use Vented\Commands\ProjectsAppsActionRunsIndexCommand;
use Vented\Commands\ProjectsAppsActionRunsShowCommand;
use Vented\Commands\ProjectsAppsActionRunsStoreCommand;
use Vented\Commands\ProjectsAppsBindingsCommand;
use Vented\Commands\ProjectsAppsBindingsDestroyCommand;
use Vented\Commands\ProjectsAppsBindingsRotateCommand;
use Vented\Commands\ProjectsAppsBindingsStoreCommand;
use Vented\Commands\ProjectsAppsBindingsUpdateCommand;
use Vented\Commands\ProjectsAppsConfigurationCommand;
use Vented\Commands\ProjectsAppsDeployCommand;
use Vented\Commands\ProjectsAppsDestroyCommand;
use Vented\Commands\ProjectsAppsDomainsCommand;
use Vented\Commands\ProjectsAppsIndexCommand;
use Vented\Commands\ProjectsAppsLogsCommand;
use Vented\Commands\ProjectsAppsRestartCommand;
use Vented\Commands\ProjectsAppsSecurityCommand;
use Vented\Commands\ProjectsAppsSecurityFindingsNotMalwareCommand;
use Vented\Commands\ProjectsAppsSecurityFindingsQuarantineCommand;
use Vented\Commands\ProjectsAppsSecurityFindingsRestoreCommand;
use Vented\Commands\ProjectsAppsSecurityRefreshCommand;
use Vented\Commands\ProjectsAppsSetupCommand;
use Vented\Commands\ProjectsAppsShowCommand;
use Vented\Commands\ProjectsAppsSleepCommand;
use Vented\Commands\ProjectsAppsStartCommand;
use Vented\Commands\ProjectsAppsStopCommand;
use Vented\Commands\ProjectsAppsStorageCommand;
use Vented\Commands\ProjectsAppsStorageSlotsCommand;
use Vented\Commands\ProjectsAppsStoreCommand;
use Vented\Commands\ProjectsAppsTerminalCommand;
use Vented\Commands\ProjectsAppsTrafficCommand;
use Vented\Commands\ProjectsAppsUpdateCommand;
use Vented\Commands\ProjectsAppsWakeCommand;
use Vented\Commands\ProjectsBackupsDestroyCommand;
use Vented\Commands\ProjectsBackupsIndexCommand;
use Vented\Commands\ProjectsBackupsStoreCommand;
use Vented\Commands\ProjectsBillingCancellationsStoreCommand;
use Vented\Commands\ProjectsBillingChangesStoreCommand;
use Vented\Commands\ProjectsBillingInvoicesConfirmationsStoreCommand;
use Vented\Commands\ProjectsBillingInvoicesDownloadCommand;
use Vented\Commands\ProjectsBillingInvoicesShowCommand;
use Vented\Commands\ProjectsBillingOperationsConfirmationsStoreCommand;
use Vented\Commands\ProjectsBillingOperationsShowCommand;
use Vented\Commands\ProjectsBillingPaymentMethodsStoreCommand;
use Vented\Commands\ProjectsBillingQuotesStoreCommand;
use Vented\Commands\ProjectsBillingSetupIntentsStoreCommand;
use Vented\Commands\ProjectsBillingShowCommand;
use Vented\Commands\ProjectsBlockStoragesBackupsCommand;
use Vented\Commands\ProjectsBlockStoragesDestroyCommand;
use Vented\Commands\ProjectsBlockStoragesEraseCommand;
use Vented\Commands\ProjectsBlockStoragesIndexCommand;
use Vented\Commands\ProjectsBlockStoragesShowCommand;
use Vented\Commands\ProjectsBlockStoragesStoreCommand;
use Vented\Commands\ProjectsBlockStoragesUpdateCommand;
use Vented\Commands\ProjectsBucketsAccessCommand;
use Vented\Commands\ProjectsBucketsDestroyCommand;
use Vented\Commands\ProjectsBucketsIndexCommand;
use Vented\Commands\ProjectsBucketsShowCommand;
use Vented\Commands\ProjectsBucketsStoreCommand;
use Vented\Commands\ProjectsBuildConfigsBuildsIndexCommand;
use Vented\Commands\ProjectsBuildConfigsDestroyCommand;
use Vented\Commands\ProjectsBuildConfigsGitSyncPushesStoreCommand;
use Vented\Commands\ProjectsBuildConfigsGitSyncResetsStoreCommand;
use Vented\Commands\ProjectsBuildConfigsGitSyncResolutionsStoreCommand;
use Vented\Commands\ProjectsBuildConfigsGitSyncShowCommand;
use Vented\Commands\ProjectsBuildConfigsGitSyncUpdateCommand;
use Vented\Commands\ProjectsBuildConfigsIndexCommand;
use Vented\Commands\ProjectsBuildConfigsShowCommand;
use Vented\Commands\ProjectsBuildConfigsStoreCommand;
use Vented\Commands\ProjectsBuildConfigsTriggersDestroyCommand;
use Vented\Commands\ProjectsBuildConfigsTriggersIndexCommand;
use Vented\Commands\ProjectsBuildConfigsTriggersStoreCommand;
use Vented\Commands\ProjectsBuildConfigsTriggersUpdateCommand;
use Vented\Commands\ProjectsBuildConfigsUpdateCommand;
use Vented\Commands\ProjectsBuildGroupsDestroyCommand;
use Vented\Commands\ProjectsBuildGroupsStoreCommand;
use Vented\Commands\ProjectsBuildGroupsUpdateCommand;
use Vented\Commands\ProjectsBuildsOutputIndexCommand;
use Vented\Commands\ProjectsDeploysIndexCommand;
use Vented\Commands\ProjectsDeploysStoreCommand;
use Vented\Commands\ProjectsDeploysUpdateCommand;
use Vented\Commands\ProjectsDestroyCommand;
use Vented\Commands\ProjectsDevelopersIndexCommand;
use Vented\Commands\ProjectsDevelopersRepositoriesCommand;
use Vented\Commands\ProjectsDevelopersRepositoriesStoreCommand;
use Vented\Commands\ProjectsDnsCertificatesBindingsDestroyCommand;
use Vented\Commands\ProjectsDnsCertificatesBindingsUpdateCommand;
use Vented\Commands\ProjectsDnsCertificatesDestroyCommand;
use Vented\Commands\ProjectsDnsCertificatesIndexCommand;
use Vented\Commands\ProjectsDnsCertificatesRotateCommand;
use Vented\Commands\ProjectsDnsCertificatesShowCommand;
use Vented\Commands\ProjectsDnsCertificatesStoreCommand;
use Vented\Commands\ProjectsDnsCertificatesUpdateCommand;
use Vented\Commands\ProjectsDnsProviderDetectIndexCommand;
use Vented\Commands\ProjectsDnsSubdomainsIndexCommand;
use Vented\Commands\ProjectsDnsZonesAopUpdateCommand;
use Vented\Commands\ProjectsDnsZonesBindingsConflictsCommand;
use Vented\Commands\ProjectsDnsZonesBindingsDestroyCommand;
use Vented\Commands\ProjectsDnsZonesBindingsIndexCommand;
use Vented\Commands\ProjectsDnsZonesBindingsProxyUpdateCommand;
use Vented\Commands\ProjectsDnsZonesBindingsStoreCommand;
use Vented\Commands\ProjectsDnsZonesBindingsTlsUpdateCommand;
use Vented\Commands\ProjectsDnsZonesBindingsUpdateCommand;
use Vented\Commands\ProjectsDnsZonesCachePurgeSettingUpdateCommand;
use Vented\Commands\ProjectsDnsZonesDestroyCommand;
use Vented\Commands\ProjectsDnsZonesExportCommand;
use Vented\Commands\ProjectsDnsZonesIndexCommand;
use Vented\Commands\ProjectsDnsZonesOriginCertificateStoreCommand;
use Vented\Commands\ProjectsDnsZonesProviderEdgeSettingsShowCommand;
use Vented\Commands\ProjectsDnsZonesProviderEdgeSettingsUpdateCommand;
use Vented\Commands\ProjectsDnsZonesProviderPlanCommand;
use Vented\Commands\ProjectsDnsZonesProviderSyncCommand;
use Vented\Commands\ProjectsDnsZonesPurgeCacheStoreCommand;
use Vented\Commands\ProjectsDnsZonesRecordsDestroyCommand;
use Vented\Commands\ProjectsDnsZonesRecordsIndexCommand;
use Vented\Commands\ProjectsDnsZonesRecordsStoreCommand;
use Vented\Commands\ProjectsDnsZonesRecordsUpdateCommand;
use Vented\Commands\ProjectsDnsZonesShowCommand;
use Vented\Commands\ProjectsDnsZonesStatusCommand;
use Vented\Commands\ProjectsDnsZonesStoreCommand;
use Vented\Commands\ProjectsDnsZonesUpdateCommand;
use Vented\Commands\ProjectsEmailDomainsAccessCommand;
use Vented\Commands\ProjectsEmailDomainsDestroyCommand;
use Vented\Commands\ProjectsEmailDomainsIndexCommand;
use Vented\Commands\ProjectsEmailDomainsLogsCommand;
use Vented\Commands\ProjectsEmailDomainsShowCommand;
use Vented\Commands\ProjectsEmailDomainsStoreCommand;
use Vented\Commands\ProjectsErrorPagesShowCommand;
use Vented\Commands\ProjectsErrorPagesUpdateCommand;
use Vented\Commands\ProjectsFirewallIpFilteringShowCommand;
use Vented\Commands\ProjectsFirewallRuleChecksStoreCommand;
use Vented\Commands\ProjectsFirewallRulesetsDestroyCommand;
use Vented\Commands\ProjectsFirewallRulesetsIndexCommand;
use Vented\Commands\ProjectsFirewallRulesetsShowCommand;
use Vented\Commands\ProjectsFirewallRulesetsStoreCommand;
use Vented\Commands\ProjectsFirewallRulesetsUpdateCommand;
use Vented\Commands\ProjectsFirewallShowCommand;
use Vented\Commands\ProjectsFirewallUpdateCommand;
use Vented\Commands\ProjectsFrameworkDetectionShowCommand;
use Vented\Commands\ProjectsGitConnectionsBranchesCommand;
use Vented\Commands\ProjectsGitConnectionsFrameworkCommand;
use Vented\Commands\ProjectsGitConnectionsRepositoriesCommand;
use Vented\Commands\ProjectsGitRepositoriesHostKeyTrustCommand;
use Vented\Commands\ProjectsIndexCommand;
use Vented\Commands\ProjectsLocationMovesCancelCommand;
use Vented\Commands\ProjectsLocationMovesPreflightCommand;
use Vented\Commands\ProjectsLocationMovesStoreCommand;
use Vented\Commands\ProjectsMembersDestroyCommand;
use Vented\Commands\ProjectsMembersIndexCommand;
use Vented\Commands\ProjectsMembersInvitationsDestroyCommand;
use Vented\Commands\ProjectsMembersInvitationsIndexCommand;
use Vented\Commands\ProjectsMembersInvitationsStoreCommand;
use Vented\Commands\ProjectsMembersUpdateCommand;
use Vented\Commands\ProjectsObjectStoragesBackupsCommand;
use Vented\Commands\ProjectsObjectStoragesDestroyCommand;
use Vented\Commands\ProjectsObjectStoragesIndexCommand;
use Vented\Commands\ProjectsObjectStoragesShowCommand;
use Vented\Commands\ProjectsObjectStoragesStoreCommand;
use Vented\Commands\ProjectsOverviewCommand;
use Vented\Commands\ProjectsPinDestroyCommand;
use Vented\Commands\ProjectsPinStoreCommand;
use Vented\Commands\ProjectsPrivateNetworkDestroyCommand;
use Vented\Commands\ProjectsPrivateNetworkShowCommand;
use Vented\Commands\ProjectsPrivateNetworkUpdateCommand;
use Vented\Commands\ProjectsSecurityRefreshCommand;
use Vented\Commands\ProjectsSecurityShowCommand;
use Vented\Commands\ProjectsServicesBackupsCommand;
use Vented\Commands\ProjectsServicesBindingsCommand;
use Vented\Commands\ProjectsServicesBindingsDestroyCommand;
use Vented\Commands\ProjectsServicesBindingsOutputsCommand;
use Vented\Commands\ProjectsServicesBindingsRotateCommand;
use Vented\Commands\ProjectsServicesBindingsStoreCommand;
use Vented\Commands\ProjectsServicesBindingsUpdateCommand;
use Vented\Commands\ProjectsServicesConfigurationCommand;
use Vented\Commands\ProjectsServicesDestroyCommand;
use Vented\Commands\ProjectsServicesIndexCommand;
use Vented\Commands\ProjectsServicesOutputsCommand;
use Vented\Commands\ProjectsServicesRestoreCommand;
use Vented\Commands\ProjectsServicesShowCommand;
use Vented\Commands\ProjectsServicesStoreCommand;
use Vented\Commands\ProjectsServicesUpdateCommand;
use Vented\Commands\ProjectsSettingsShowCommand;
use Vented\Commands\ProjectsSettingsUpdateCommand;
use Vented\Commands\ProjectsSshKeysDestroyCommand;
use Vented\Commands\ProjectsSshKeysIndexCommand;
use Vented\Commands\ProjectsSshKeysStoreCommand;
use Vented\Commands\ProjectsStackCandidatesStoreCommand;
use Vented\Commands\ProjectsStackOperationsStoreCommand;
use Vented\Commands\ProjectsStackOperationsUpdateCommand;
use Vented\Commands\ProjectsStacksDestroyCommand;
use Vented\Commands\ProjectsStacksIndexCommand;
use Vented\Commands\ProjectsStacksShowCommand;
use Vented\Commands\ProjectsStacksStoreCommand;
use Vented\Commands\ProjectsStacksUpdateCommand;
use Vented\Commands\ProjectsStaticSitesContentDeploymentsStoreCommand;
use Vented\Commands\ProjectsStaticSitesContentGrantsStoreCommand;
use Vented\Commands\ProjectsStaticSitesContentPublishesStoreCommand;
use Vented\Commands\ProjectsStaticSitesDeploymentsCommand;
use Vented\Commands\ProjectsStaticSitesDestroyCommand;
use Vented\Commands\ProjectsStaticSitesDomainsCommand;
use Vented\Commands\ProjectsStaticSitesIndexCommand;
use Vented\Commands\ProjectsStaticSitesSettingsCommand;
use Vented\Commands\ProjectsStaticSitesShowCommand;
use Vented\Commands\ProjectsStaticSitesStoreCommand;
use Vented\Commands\ProjectsStaticSitesUpdateCommand;
use Vented\Commands\ProjectsStorageSettingsShowCommand;
use Vented\Commands\ProjectsStorageSettingsUpdateCommand;
use Vented\Commands\ProjectsStoragesFileContentsShowCommand;
use Vented\Commands\ProjectsStoragesFileContentsUpdateCommand;
use Vented\Commands\ProjectsStoragesFilesDestroyCommand;
use Vented\Commands\ProjectsStoragesFilesDownloadCommand;
use Vented\Commands\ProjectsStoragesFilesIndexCommand;
use Vented\Commands\ProjectsStoragesFilesShowCommand;
use Vented\Commands\ProjectsStoragesFilesStoreCommand;
use Vented\Commands\ProjectsStoragesFilesUpdateCommand;
use Vented\Commands\ProjectsStoragesFileTreesIndexCommand;
use Vented\Commands\ProjectsStoragesFileUploadsDestroyCommand;
use Vented\Commands\ProjectsStoragesFileUploadsPartsUpdateCommand;
use Vented\Commands\ProjectsStoragesFileUploadsShowCommand;
use Vented\Commands\ProjectsStoragesFileUploadsStoreCommand;
use Vented\Commands\ProjectsStoragesFileUploadsUpdateCommand;
use Vented\Commands\ProjectsStoreCommand;
use Vented\Commands\ProjectsTrafficShowCommand;
use Vented\Commands\ProjectsTunnelsAgentSetupCommand;
use Vented\Commands\ProjectsTunnelsDestroyCommand;
use Vented\Commands\ProjectsTunnelsIndexCommand;
use Vented\Commands\ProjectsTunnelsShowCommand;
use Vented\Commands\ProjectsTunnelsStartCommand;
use Vented\Commands\ProjectsTunnelsStopCommand;
use Vented\Commands\ProjectsTunnelsStoreCommand;
use Vented\Commands\ProjectsTunnelsTunnelAgentSetupCommand;
use Vented\Commands\RealtimeShowCommand;
use Vented\Commands\SearchIndexCommand;
use Vented\Commands\SupportKbIndexCommand;
use Vented\Commands\SupportKbShowCommand;
use Vented\Commands\SupportOverviewCommand;
use Vented\Commands\SupportPlansCommand;
use Vented\Commands\SupportTicketsCreateCommand;
use Vented\Commands\SupportTicketsIndexCommand;
use Vented\Commands\SupportTicketsRepliesDestroyCommand;
use Vented\Commands\SupportTicketsRepliesStoreCommand;
use Vented\Commands\SupportTicketsRepliesUpdateCommand;
use Vented\Commands\SupportTicketsShowCommand;
use Vented\Commands\SupportTicketsStoreCommand;

final class CommandRegistry
{
    /** @var list<class-string<Command>> */
    public const COMMANDS = [
        AccountAiAgentsIndexCommand::class,
        AccountApiTokensCurrentCommand::class,
        AccountApiTokensDestroyCommand::class,
        AccountApiTokensIndexCommand::class,
        AccountApiTokensRotateCommand::class,
        AccountApiTokensStoreCommand::class,
        AccountApiTokensUpdateCommand::class,
        AccountApprovalDevicesDecisionsStoreCommand::class,
        AccountApprovalDevicesDestroyCommand::class,
        AccountApprovalDevicesShowCommand::class,
        AccountApprovalDevicesStoreCommand::class,
        AccountAppsIndexCommand::class,
        AccountFlowsDestroyCommand::class,
        AccountFlowsRunsStoreCommand::class,
        AccountFlowsShowCommand::class,
        AccountFlowsUpdateCommand::class,
        AccountGettingStartedShowCommand::class,
        AccountGettingStartedUpdateCommand::class,
        AccountOrganizationsDestroyCommand::class,
        AccountOrganizationsDnsProvidersIndexCommand::class,
        AccountOrganizationsGitConnectionsIndexCommand::class,
        AccountOrganizationsIndexCommand::class,
        AccountOrganizationsInvitationsDestroyCommand::class,
        AccountOrganizationsInvitationsStoreCommand::class,
        AccountOrganizationsMembersDestroyCommand::class,
        AccountOrganizationsMembersIndexCommand::class,
        AccountOrganizationsMembersUpdateCommand::class,
        AccountOrganizationsSettingsCommand::class,
        AccountOrganizationsShowCommand::class,
        AccountOrganizationsStoreCommand::class,
        AccountOrganizationsTransferCommand::class,
        AccountOrganizationsTransferAcceptCommand::class,
        AccountOrganizationsTransferCancelCommand::class,
        AccountOrganizationsUpdateCommand::class,
        AccountOverviewCommand::class,
        AccountPushDevicesDestroyCommand::class,
        AccountPushDevicesStoreCommand::class,
        AccountSettingsShowCommand::class,
        AccountSettingsUpdateCommand::class,
        AccountSshKeysDestroyCommand::class,
        AccountSshKeysIndexCommand::class,
        AccountSshKeysStoreCommand::class,
        AccountTwoFactorShowCommand::class,
        BillingInvoicesDownloadCommand::class,
        BillingInvoicesIndexCommand::class,
        BillingOverviewCommand::class,
        KbSearchIndexCommand::class,
        NotificationsIndexCommand::class,
        NotificationsReadCommand::class,
        NotificationsReadAllCommand::class,
        PlatformLocationsIndexCommand::class,
        ProjectsAccessShowCommand::class,
        ProjectsAccessSignInsIndexCommand::class,
        ProjectsAccessSignOutsStoreCommand::class,
        ProjectsAccessUpdateCommand::class,
        ProjectsActivityIndexCommand::class,
        ProjectsAppsActionRunsDestroyCommand::class,
        ProjectsAppsActionRunsIndexCommand::class,
        ProjectsAppsActionRunsShowCommand::class,
        ProjectsAppsActionRunsStoreCommand::class,
        ProjectsAppsBindingsCommand::class,
        ProjectsAppsBindingsDestroyCommand::class,
        ProjectsAppsBindingsRotateCommand::class,
        ProjectsAppsBindingsStoreCommand::class,
        ProjectsAppsBindingsUpdateCommand::class,
        ProjectsAppsConfigurationCommand::class,
        ProjectsAppsDeployCommand::class,
        ProjectsAppsDestroyCommand::class,
        ProjectsAppsDomainsCommand::class,
        ProjectsAppsIndexCommand::class,
        ProjectsAppsLogsCommand::class,
        ProjectsAppsRestartCommand::class,
        ProjectsAppsSecurityCommand::class,
        ProjectsAppsSecurityFindingsNotMalwareCommand::class,
        ProjectsAppsSecurityFindingsQuarantineCommand::class,
        ProjectsAppsSecurityFindingsRestoreCommand::class,
        ProjectsAppsSecurityRefreshCommand::class,
        ProjectsAppsSetupCommand::class,
        ProjectsAppsShowCommand::class,
        ProjectsAppsSleepCommand::class,
        ProjectsAppsStartCommand::class,
        ProjectsAppsStopCommand::class,
        ProjectsAppsStorageCommand::class,
        ProjectsAppsStorageSlotsCommand::class,
        ProjectsAppsStoreCommand::class,
        ProjectsAppsTerminalCommand::class,
        ProjectsAppsTrafficCommand::class,
        ProjectsAppsUpdateCommand::class,
        ProjectsAppsWakeCommand::class,
        ProjectsBackupsDestroyCommand::class,
        ProjectsBackupsIndexCommand::class,
        ProjectsBackupsStoreCommand::class,
        ProjectsBillingCancellationsStoreCommand::class,
        ProjectsBillingChangesStoreCommand::class,
        ProjectsBillingInvoicesConfirmationsStoreCommand::class,
        ProjectsBillingInvoicesDownloadCommand::class,
        ProjectsBillingInvoicesShowCommand::class,
        ProjectsBillingOperationsConfirmationsStoreCommand::class,
        ProjectsBillingOperationsShowCommand::class,
        ProjectsBillingPaymentMethodsStoreCommand::class,
        ProjectsBillingQuotesStoreCommand::class,
        ProjectsBillingSetupIntentsStoreCommand::class,
        ProjectsBillingShowCommand::class,
        ProjectsBlockStoragesBackupsCommand::class,
        ProjectsBlockStoragesDestroyCommand::class,
        ProjectsBlockStoragesEraseCommand::class,
        ProjectsBlockStoragesIndexCommand::class,
        ProjectsBlockStoragesShowCommand::class,
        ProjectsBlockStoragesStoreCommand::class,
        ProjectsBlockStoragesUpdateCommand::class,
        ProjectsBucketsAccessCommand::class,
        ProjectsBucketsDestroyCommand::class,
        ProjectsBucketsIndexCommand::class,
        ProjectsBucketsShowCommand::class,
        ProjectsBucketsStoreCommand::class,
        ProjectsBuildConfigsBuildsIndexCommand::class,
        ProjectsBuildConfigsDestroyCommand::class,
        ProjectsBuildConfigsGitSyncPushesStoreCommand::class,
        ProjectsBuildConfigsGitSyncResetsStoreCommand::class,
        ProjectsBuildConfigsGitSyncResolutionsStoreCommand::class,
        ProjectsBuildConfigsGitSyncShowCommand::class,
        ProjectsBuildConfigsGitSyncUpdateCommand::class,
        ProjectsBuildConfigsIndexCommand::class,
        ProjectsBuildConfigsShowCommand::class,
        ProjectsBuildConfigsStoreCommand::class,
        ProjectsBuildConfigsTriggersDestroyCommand::class,
        ProjectsBuildConfigsTriggersIndexCommand::class,
        ProjectsBuildConfigsTriggersStoreCommand::class,
        ProjectsBuildConfigsTriggersUpdateCommand::class,
        ProjectsBuildConfigsUpdateCommand::class,
        ProjectsBuildGroupsDestroyCommand::class,
        ProjectsBuildGroupsStoreCommand::class,
        ProjectsBuildGroupsUpdateCommand::class,
        ProjectsBuildsOutputIndexCommand::class,
        ProjectsDeploysIndexCommand::class,
        ProjectsDeploysStoreCommand::class,
        ProjectsDeploysUpdateCommand::class,
        ProjectsDestroyCommand::class,
        ProjectsDevelopersIndexCommand::class,
        ProjectsDevelopersRepositoriesCommand::class,
        ProjectsDevelopersRepositoriesStoreCommand::class,
        ProjectsDnsCertificatesBindingsDestroyCommand::class,
        ProjectsDnsCertificatesBindingsUpdateCommand::class,
        ProjectsDnsCertificatesDestroyCommand::class,
        ProjectsDnsCertificatesIndexCommand::class,
        ProjectsDnsCertificatesRotateCommand::class,
        ProjectsDnsCertificatesShowCommand::class,
        ProjectsDnsCertificatesStoreCommand::class,
        ProjectsDnsCertificatesUpdateCommand::class,
        ProjectsDnsProviderDetectIndexCommand::class,
        ProjectsDnsSubdomainsIndexCommand::class,
        ProjectsDnsZonesAopUpdateCommand::class,
        ProjectsDnsZonesBindingsConflictsCommand::class,
        ProjectsDnsZonesBindingsDestroyCommand::class,
        ProjectsDnsZonesBindingsIndexCommand::class,
        ProjectsDnsZonesBindingsProxyUpdateCommand::class,
        ProjectsDnsZonesBindingsStoreCommand::class,
        ProjectsDnsZonesBindingsTlsUpdateCommand::class,
        ProjectsDnsZonesBindingsUpdateCommand::class,
        ProjectsDnsZonesCachePurgeSettingUpdateCommand::class,
        ProjectsDnsZonesDestroyCommand::class,
        ProjectsDnsZonesExportCommand::class,
        ProjectsDnsZonesIndexCommand::class,
        ProjectsDnsZonesOriginCertificateStoreCommand::class,
        ProjectsDnsZonesProviderEdgeSettingsShowCommand::class,
        ProjectsDnsZonesProviderEdgeSettingsUpdateCommand::class,
        ProjectsDnsZonesProviderPlanCommand::class,
        ProjectsDnsZonesProviderSyncCommand::class,
        ProjectsDnsZonesPurgeCacheStoreCommand::class,
        ProjectsDnsZonesRecordsDestroyCommand::class,
        ProjectsDnsZonesRecordsIndexCommand::class,
        ProjectsDnsZonesRecordsStoreCommand::class,
        ProjectsDnsZonesRecordsUpdateCommand::class,
        ProjectsDnsZonesShowCommand::class,
        ProjectsDnsZonesStatusCommand::class,
        ProjectsDnsZonesStoreCommand::class,
        ProjectsDnsZonesUpdateCommand::class,
        ProjectsEmailDomainsAccessCommand::class,
        ProjectsEmailDomainsDestroyCommand::class,
        ProjectsEmailDomainsIndexCommand::class,
        ProjectsEmailDomainsLogsCommand::class,
        ProjectsEmailDomainsShowCommand::class,
        ProjectsEmailDomainsStoreCommand::class,
        ProjectsErrorPagesShowCommand::class,
        ProjectsErrorPagesUpdateCommand::class,
        ProjectsFirewallIpFilteringShowCommand::class,
        ProjectsFirewallRuleChecksStoreCommand::class,
        ProjectsFirewallRulesetsDestroyCommand::class,
        ProjectsFirewallRulesetsIndexCommand::class,
        ProjectsFirewallRulesetsShowCommand::class,
        ProjectsFirewallRulesetsStoreCommand::class,
        ProjectsFirewallRulesetsUpdateCommand::class,
        ProjectsFirewallShowCommand::class,
        ProjectsFirewallUpdateCommand::class,
        ProjectsFrameworkDetectionShowCommand::class,
        ProjectsGitConnectionsBranchesCommand::class,
        ProjectsGitConnectionsFrameworkCommand::class,
        ProjectsGitConnectionsRepositoriesCommand::class,
        ProjectsGitRepositoriesHostKeyTrustCommand::class,
        ProjectsIndexCommand::class,
        ProjectsLocationMovesCancelCommand::class,
        ProjectsLocationMovesPreflightCommand::class,
        ProjectsLocationMovesStoreCommand::class,
        ProjectsMembersDestroyCommand::class,
        ProjectsMembersIndexCommand::class,
        ProjectsMembersInvitationsDestroyCommand::class,
        ProjectsMembersInvitationsIndexCommand::class,
        ProjectsMembersInvitationsStoreCommand::class,
        ProjectsMembersUpdateCommand::class,
        ProjectsObjectStoragesBackupsCommand::class,
        ProjectsObjectStoragesDestroyCommand::class,
        ProjectsObjectStoragesIndexCommand::class,
        ProjectsObjectStoragesShowCommand::class,
        ProjectsObjectStoragesStoreCommand::class,
        ProjectsOverviewCommand::class,
        ProjectsPinDestroyCommand::class,
        ProjectsPinStoreCommand::class,
        ProjectsPrivateNetworkDestroyCommand::class,
        ProjectsPrivateNetworkShowCommand::class,
        ProjectsPrivateNetworkUpdateCommand::class,
        ProjectsSecurityRefreshCommand::class,
        ProjectsSecurityShowCommand::class,
        ProjectsServicesBackupsCommand::class,
        ProjectsServicesBindingsCommand::class,
        ProjectsServicesBindingsDestroyCommand::class,
        ProjectsServicesBindingsOutputsCommand::class,
        ProjectsServicesBindingsRotateCommand::class,
        ProjectsServicesBindingsStoreCommand::class,
        ProjectsServicesBindingsUpdateCommand::class,
        ProjectsServicesConfigurationCommand::class,
        ProjectsServicesDestroyCommand::class,
        ProjectsServicesIndexCommand::class,
        ProjectsServicesOutputsCommand::class,
        ProjectsServicesRestoreCommand::class,
        ProjectsServicesShowCommand::class,
        ProjectsServicesStoreCommand::class,
        ProjectsServicesUpdateCommand::class,
        ProjectsSettingsShowCommand::class,
        ProjectsSettingsUpdateCommand::class,
        ProjectsSshKeysDestroyCommand::class,
        ProjectsSshKeysIndexCommand::class,
        ProjectsSshKeysStoreCommand::class,
        ProjectsStackCandidatesStoreCommand::class,
        ProjectsStackOperationsStoreCommand::class,
        ProjectsStackOperationsUpdateCommand::class,
        ProjectsStacksDestroyCommand::class,
        ProjectsStacksIndexCommand::class,
        ProjectsStacksShowCommand::class,
        ProjectsStacksStoreCommand::class,
        ProjectsStacksUpdateCommand::class,
        ProjectsStaticSitesContentDeploymentsStoreCommand::class,
        ProjectsStaticSitesContentGrantsStoreCommand::class,
        ProjectsStaticSitesContentPublishesStoreCommand::class,
        ProjectsStaticSitesDeploymentsCommand::class,
        ProjectsStaticSitesDestroyCommand::class,
        ProjectsStaticSitesDomainsCommand::class,
        ProjectsStaticSitesIndexCommand::class,
        ProjectsStaticSitesSettingsCommand::class,
        ProjectsStaticSitesShowCommand::class,
        ProjectsStaticSitesStoreCommand::class,
        ProjectsStaticSitesUpdateCommand::class,
        ProjectsStorageSettingsShowCommand::class,
        ProjectsStorageSettingsUpdateCommand::class,
        ProjectsStoragesFileContentsShowCommand::class,
        ProjectsStoragesFileContentsUpdateCommand::class,
        ProjectsStoragesFileTreesIndexCommand::class,
        ProjectsStoragesFileUploadsDestroyCommand::class,
        ProjectsStoragesFileUploadsPartsUpdateCommand::class,
        ProjectsStoragesFileUploadsShowCommand::class,
        ProjectsStoragesFileUploadsStoreCommand::class,
        ProjectsStoragesFileUploadsUpdateCommand::class,
        ProjectsStoragesFilesDestroyCommand::class,
        ProjectsStoragesFilesDownloadCommand::class,
        ProjectsStoragesFilesIndexCommand::class,
        ProjectsStoragesFilesShowCommand::class,
        ProjectsStoragesFilesStoreCommand::class,
        ProjectsStoragesFilesUpdateCommand::class,
        ProjectsStoreCommand::class,
        ProjectsTrafficShowCommand::class,
        ProjectsTunnelsAgentSetupCommand::class,
        ProjectsTunnelsDestroyCommand::class,
        ProjectsTunnelsIndexCommand::class,
        ProjectsTunnelsShowCommand::class,
        ProjectsTunnelsStartCommand::class,
        ProjectsTunnelsStopCommand::class,
        ProjectsTunnelsStoreCommand::class,
        ProjectsTunnelsTunnelAgentSetupCommand::class,
        RealtimeShowCommand::class,
        SearchIndexCommand::class,
        SupportKbIndexCommand::class,
        SupportKbShowCommand::class,
        SupportOverviewCommand::class,
        SupportPlansCommand::class,
        SupportTicketsCreateCommand::class,
        SupportTicketsIndexCommand::class,
        SupportTicketsRepliesDestroyCommand::class,
        SupportTicketsRepliesStoreCommand::class,
        SupportTicketsRepliesUpdateCommand::class,
        SupportTicketsShowCommand::class,
        SupportTicketsStoreCommand::class,
    ];

    /** @return list<class-string<Command>> */
    public static function all(): array
    {
        return self::COMMANDS;
    }
}
