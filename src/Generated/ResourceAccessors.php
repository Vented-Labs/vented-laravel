<?php

declare(strict_types=1);

namespace Vented\Generated;

use Vented\Resources\AccessResource;
use Vented\Resources\AccessSignInsResource;
use Vented\Resources\AccessSignOutsResource;
use Vented\Resources\AccountAppsResource;
use Vented\Resources\AccountBillingResource;
use Vented\Resources\AccountInvoicesResource;
use Vented\Resources\AccountResource;
use Vented\Resources\AccountSettingsResource;
use Vented\Resources\AccountSshKeysResource;
use Vented\Resources\ActivityResource;
use Vented\Resources\AiAgentsResource;
use Vented\Resources\ApiTokensResource;
use Vented\Resources\AppActionRunsResource;
use Vented\Resources\AppBindingsResource;
use Vented\Resources\AppDeployResource;
use Vented\Resources\AppDomainsResource;
use Vented\Resources\AppLogsResource;
use Vented\Resources\ApprovalDeviceDecisionsResource;
use Vented\Resources\ApprovalDevicesResource;
use Vented\Resources\AppSecurityFindingsResource;
use Vented\Resources\AppSecurityResource;
use Vented\Resources\AppsResource;
use Vented\Resources\AppStorageSlotsResource;
use Vented\Resources\BackupsResource;
use Vented\Resources\BillingCancellationsResource;
use Vented\Resources\BillingChangesResource;
use Vented\Resources\BillingInvoiceConfirmationsResource;
use Vented\Resources\BillingInvoicesResource;
use Vented\Resources\BillingOperationConfirmationsResource;
use Vented\Resources\BillingOperationsResource;
use Vented\Resources\BillingPaymentMethodsResource;
use Vented\Resources\BillingQuotesResource;
use Vented\Resources\BillingResource;
use Vented\Resources\BillingSetupIntentsResource;
use Vented\Resources\BlockStorageBackupsResource;
use Vented\Resources\BlockStoragesResource;
use Vented\Resources\BucketAccessResource;
use Vented\Resources\BucketsResource;
use Vented\Resources\BuildConfigBuildsResource;
use Vented\Resources\BuildConfigGitSyncPushesResource;
use Vented\Resources\BuildConfigGitSyncResetsResource;
use Vented\Resources\BuildConfigGitSyncResolutionsResource;
use Vented\Resources\BuildConfigGitSyncResource;
use Vented\Resources\BuildConfigsResource;
use Vented\Resources\BuildConfigTriggersResource;
use Vented\Resources\BuildGroupsResource;
use Vented\Resources\BuildOutputResource;
use Vented\Resources\DeploysResource;
use Vented\Resources\DeveloperRepositoriesResource;
use Vented\Resources\DevelopersResource;
use Vented\Resources\DnsCertificateBindingsResource;
use Vented\Resources\DnsCertificatesResource;
use Vented\Resources\DnsProviderDetectResource;
use Vented\Resources\DnsSubdomainsResource;
use Vented\Resources\DnsZoneAopResource;
use Vented\Resources\DnsZoneBindingConflictsResource;
use Vented\Resources\DnsZoneBindingProxyResource;
use Vented\Resources\DnsZoneBindingsResource;
use Vented\Resources\DnsZoneBindingTlsResource;
use Vented\Resources\DnsZoneCachePurgeSettingResource;
use Vented\Resources\DnsZoneOriginCertificateResource;
use Vented\Resources\DnsZoneProviderEdgeSettingsResource;
use Vented\Resources\DnsZoneProviderPlanResource;
use Vented\Resources\DnsZoneProviderResource;
use Vented\Resources\DnsZonePurgeCacheResource;
use Vented\Resources\DnsZoneRecordsResource;
use Vented\Resources\DnsZonesResource;
use Vented\Resources\EmailDomainAccessResource;
use Vented\Resources\EmailDomainLogsResource;
use Vented\Resources\EmailDomainsResource;
use Vented\Resources\ErrorPagesResource;
use Vented\Resources\FirewallIpFilteringResource;
use Vented\Resources\FirewallResource;
use Vented\Resources\FirewallRuleChecksResource;
use Vented\Resources\FirewallRulesetsResource;
use Vented\Resources\FlowRunsResource;
use Vented\Resources\FlowsResource;
use Vented\Resources\FrameworkDetectionResource;
use Vented\Resources\GettingStartedResource;
use Vented\Resources\GitConnectionBranchesResource;
use Vented\Resources\GitConnectionRepositoriesResource;
use Vented\Resources\GitConnectionsResource;
use Vented\Resources\GitRepositoryHostKeyResource;
use Vented\Resources\KbSearchResource;
use Vented\Resources\LocationMovePreflightResource;
use Vented\Resources\LocationMovesResource;
use Vented\Resources\MemberInvitationsResource;
use Vented\Resources\MembersResource;
use Vented\Resources\NotificationsResource;
use Vented\Resources\ObjectStorageBackupsResource;
use Vented\Resources\ObjectStoragesResource;
use Vented\Resources\OrganizationDnsProvidersResource;
use Vented\Resources\OrganizationGitConnectionsResource;
use Vented\Resources\OrganizationInvitationsResource;
use Vented\Resources\OrganizationMembersResource;
use Vented\Resources\OrganizationSettingsResource;
use Vented\Resources\OrganizationsResource;
use Vented\Resources\OrganizationTransferResource;
use Vented\Resources\PlatformLocationsResource;
use Vented\Resources\PrivateNetworkResource;
use Vented\Resources\ProjectPinsResource;
use Vented\Resources\ProjectsResource;
use Vented\Resources\PushDevicesResource;
use Vented\Resources\RealtimeResource;
use Vented\Resources\SearchResource;
use Vented\Resources\SecurityResource;
use Vented\Resources\ServiceBackupsResource;
use Vented\Resources\ServiceBindingOutputsResource;
use Vented\Resources\ServiceBindingsResource;
use Vented\Resources\ServicesResource;
use Vented\Resources\SettingsResource;
use Vented\Resources\SshKeysResource;
use Vented\Resources\StackCandidatesResource;
use Vented\Resources\StackOperationsResource;
use Vented\Resources\StacksResource;
use Vented\Resources\StaticSiteContentDeploymentsResource;
use Vented\Resources\StaticSiteContentGrantsResource;
use Vented\Resources\StaticSiteContentPublishesResource;
use Vented\Resources\StaticSiteDeploymentsResource;
use Vented\Resources\StaticSiteDomainsResource;
use Vented\Resources\StaticSiteSettingsResource;
use Vented\Resources\StaticSitesResource;
use Vented\Resources\StorageFileContentsResource;
use Vented\Resources\StorageFilesResource;
use Vented\Resources\StorageFileTreesResource;
use Vented\Resources\StorageFileUploadPartsResource;
use Vented\Resources\StorageFileUploadsResource;
use Vented\Resources\StorageSettingsResource;
use Vented\Resources\SupportKbResource;
use Vented\Resources\SupportPlansResource;
use Vented\Resources\SupportResource;
use Vented\Resources\SupportTicketRepliesResource;
use Vented\Resources\SupportTicketsResource;
use Vented\Resources\TrafficResource;
use Vented\Resources\TunnelsResource;
use Vented\Resources\TwoFactorResource;

trait ResourceAccessors
{
    public function access(): AccessResource
    {
        return new AccessResource($this);
    }

    public function accessSignIns(): AccessSignInsResource
    {
        return new AccessSignInsResource($this);
    }

    public function accessSignOuts(): AccessSignOutsResource
    {
        return new AccessSignOutsResource($this);
    }

    public function account(): AccountResource
    {
        return new AccountResource($this);
    }

    public function accountApps(): AccountAppsResource
    {
        return new AccountAppsResource($this);
    }

    public function accountBilling(): AccountBillingResource
    {
        return new AccountBillingResource($this);
    }

    public function accountInvoices(): AccountInvoicesResource
    {
        return new AccountInvoicesResource($this);
    }

    public function accountSettings(): AccountSettingsResource
    {
        return new AccountSettingsResource($this);
    }

    public function accountSshKeys(): AccountSshKeysResource
    {
        return new AccountSshKeysResource($this);
    }

    public function activity(): ActivityResource
    {
        return new ActivityResource($this);
    }

    public function aiAgents(): AiAgentsResource
    {
        return new AiAgentsResource($this);
    }

    public function apiTokens(): ApiTokensResource
    {
        return new ApiTokensResource($this);
    }

    public function appActionRuns(): AppActionRunsResource
    {
        return new AppActionRunsResource($this);
    }

    public function appBindings(): AppBindingsResource
    {
        return new AppBindingsResource($this);
    }

    public function appDeploy(): AppDeployResource
    {
        return new AppDeployResource($this);
    }

    public function appDomains(): AppDomainsResource
    {
        return new AppDomainsResource($this);
    }

    public function appLogs(): AppLogsResource
    {
        return new AppLogsResource($this);
    }

    public function appSecurity(): AppSecurityResource
    {
        return new AppSecurityResource($this);
    }

    public function appSecurityFindings(): AppSecurityFindingsResource
    {
        return new AppSecurityFindingsResource($this);
    }

    public function appStorageSlots(): AppStorageSlotsResource
    {
        return new AppStorageSlotsResource($this);
    }

    public function approvalDeviceDecisions(): ApprovalDeviceDecisionsResource
    {
        return new ApprovalDeviceDecisionsResource($this);
    }

    public function approvalDevices(): ApprovalDevicesResource
    {
        return new ApprovalDevicesResource($this);
    }

    public function apps(): AppsResource
    {
        return new AppsResource($this);
    }

    public function backups(): BackupsResource
    {
        return new BackupsResource($this);
    }

    public function billing(): BillingResource
    {
        return new BillingResource($this);
    }

    public function billingCancellations(): BillingCancellationsResource
    {
        return new BillingCancellationsResource($this);
    }

    public function billingChanges(): BillingChangesResource
    {
        return new BillingChangesResource($this);
    }

    public function billingInvoiceConfirmations(): BillingInvoiceConfirmationsResource
    {
        return new BillingInvoiceConfirmationsResource($this);
    }

    public function billingInvoices(): BillingInvoicesResource
    {
        return new BillingInvoicesResource($this);
    }

    public function billingOperationConfirmations(): BillingOperationConfirmationsResource
    {
        return new BillingOperationConfirmationsResource($this);
    }

    public function billingOperations(): BillingOperationsResource
    {
        return new BillingOperationsResource($this);
    }

    public function billingPaymentMethods(): BillingPaymentMethodsResource
    {
        return new BillingPaymentMethodsResource($this);
    }

    public function billingQuotes(): BillingQuotesResource
    {
        return new BillingQuotesResource($this);
    }

    public function billingSetupIntents(): BillingSetupIntentsResource
    {
        return new BillingSetupIntentsResource($this);
    }

    public function blockStorageBackups(): BlockStorageBackupsResource
    {
        return new BlockStorageBackupsResource($this);
    }

    public function blockStorages(): BlockStoragesResource
    {
        return new BlockStoragesResource($this);
    }

    public function bucketAccess(): BucketAccessResource
    {
        return new BucketAccessResource($this);
    }

    public function buckets(): BucketsResource
    {
        return new BucketsResource($this);
    }

    public function buildConfigBuilds(): BuildConfigBuildsResource
    {
        return new BuildConfigBuildsResource($this);
    }

    public function buildConfigGitSync(): BuildConfigGitSyncResource
    {
        return new BuildConfigGitSyncResource($this);
    }

    public function buildConfigGitSyncPushes(): BuildConfigGitSyncPushesResource
    {
        return new BuildConfigGitSyncPushesResource($this);
    }

    public function buildConfigGitSyncResets(): BuildConfigGitSyncResetsResource
    {
        return new BuildConfigGitSyncResetsResource($this);
    }

    public function buildConfigGitSyncResolutions(): BuildConfigGitSyncResolutionsResource
    {
        return new BuildConfigGitSyncResolutionsResource($this);
    }

    public function buildConfigTriggers(): BuildConfigTriggersResource
    {
        return new BuildConfigTriggersResource($this);
    }

    public function buildConfigs(): BuildConfigsResource
    {
        return new BuildConfigsResource($this);
    }

    public function buildGroups(): BuildGroupsResource
    {
        return new BuildGroupsResource($this);
    }

    public function buildOutput(): BuildOutputResource
    {
        return new BuildOutputResource($this);
    }

    public function deploys(): DeploysResource
    {
        return new DeploysResource($this);
    }

    public function developerRepositories(): DeveloperRepositoriesResource
    {
        return new DeveloperRepositoriesResource($this);
    }

    public function developers(): DevelopersResource
    {
        return new DevelopersResource($this);
    }

    public function dnsCertificateBindings(): DnsCertificateBindingsResource
    {
        return new DnsCertificateBindingsResource($this);
    }

    public function dnsCertificates(): DnsCertificatesResource
    {
        return new DnsCertificatesResource($this);
    }

    public function dnsProviderDetect(): DnsProviderDetectResource
    {
        return new DnsProviderDetectResource($this);
    }

    public function dnsSubdomains(): DnsSubdomainsResource
    {
        return new DnsSubdomainsResource($this);
    }

    public function dnsZoneAop(): DnsZoneAopResource
    {
        return new DnsZoneAopResource($this);
    }

    public function dnsZoneBindingConflicts(): DnsZoneBindingConflictsResource
    {
        return new DnsZoneBindingConflictsResource($this);
    }

    public function dnsZoneBindingProxy(): DnsZoneBindingProxyResource
    {
        return new DnsZoneBindingProxyResource($this);
    }

    public function dnsZoneBindingTls(): DnsZoneBindingTlsResource
    {
        return new DnsZoneBindingTlsResource($this);
    }

    public function dnsZoneBindings(): DnsZoneBindingsResource
    {
        return new DnsZoneBindingsResource($this);
    }

    public function dnsZoneCachePurgeSetting(): DnsZoneCachePurgeSettingResource
    {
        return new DnsZoneCachePurgeSettingResource($this);
    }

    public function dnsZoneOriginCertificate(): DnsZoneOriginCertificateResource
    {
        return new DnsZoneOriginCertificateResource($this);
    }

    public function dnsZoneProvider(): DnsZoneProviderResource
    {
        return new DnsZoneProviderResource($this);
    }

    public function dnsZoneProviderEdgeSettings(): DnsZoneProviderEdgeSettingsResource
    {
        return new DnsZoneProviderEdgeSettingsResource($this);
    }

    public function dnsZoneProviderPlan(): DnsZoneProviderPlanResource
    {
        return new DnsZoneProviderPlanResource($this);
    }

    public function dnsZonePurgeCache(): DnsZonePurgeCacheResource
    {
        return new DnsZonePurgeCacheResource($this);
    }

    public function dnsZoneRecords(): DnsZoneRecordsResource
    {
        return new DnsZoneRecordsResource($this);
    }

    public function dnsZones(): DnsZonesResource
    {
        return new DnsZonesResource($this);
    }

    public function emailDomainAccess(): EmailDomainAccessResource
    {
        return new EmailDomainAccessResource($this);
    }

    public function emailDomainLogs(): EmailDomainLogsResource
    {
        return new EmailDomainLogsResource($this);
    }

    public function emailDomains(): EmailDomainsResource
    {
        return new EmailDomainsResource($this);
    }

    public function errorPages(): ErrorPagesResource
    {
        return new ErrorPagesResource($this);
    }

    public function firewall(): FirewallResource
    {
        return new FirewallResource($this);
    }

    public function firewallIpFiltering(): FirewallIpFilteringResource
    {
        return new FirewallIpFilteringResource($this);
    }

    public function firewallRuleChecks(): FirewallRuleChecksResource
    {
        return new FirewallRuleChecksResource($this);
    }

    public function firewallRulesets(): FirewallRulesetsResource
    {
        return new FirewallRulesetsResource($this);
    }

    public function flowRuns(): FlowRunsResource
    {
        return new FlowRunsResource($this);
    }

    public function flows(): FlowsResource
    {
        return new FlowsResource($this);
    }

    public function frameworkDetection(): FrameworkDetectionResource
    {
        return new FrameworkDetectionResource($this);
    }

    public function gettingStarted(): GettingStartedResource
    {
        return new GettingStartedResource($this);
    }

    public function gitConnectionBranches(): GitConnectionBranchesResource
    {
        return new GitConnectionBranchesResource($this);
    }

    public function gitConnectionRepositories(): GitConnectionRepositoriesResource
    {
        return new GitConnectionRepositoriesResource($this);
    }

    public function gitConnections(): GitConnectionsResource
    {
        return new GitConnectionsResource($this);
    }

    public function gitRepositoryHostKey(): GitRepositoryHostKeyResource
    {
        return new GitRepositoryHostKeyResource($this);
    }

    public function kbSearch(): KbSearchResource
    {
        return new KbSearchResource($this);
    }

    public function locationMovePreflight(): LocationMovePreflightResource
    {
        return new LocationMovePreflightResource($this);
    }

    public function locationMoves(): LocationMovesResource
    {
        return new LocationMovesResource($this);
    }

    public function memberInvitations(): MemberInvitationsResource
    {
        return new MemberInvitationsResource($this);
    }

    public function members(): MembersResource
    {
        return new MembersResource($this);
    }

    public function notifications(): NotificationsResource
    {
        return new NotificationsResource($this);
    }

    public function objectStorageBackups(): ObjectStorageBackupsResource
    {
        return new ObjectStorageBackupsResource($this);
    }

    public function objectStorages(): ObjectStoragesResource
    {
        return new ObjectStoragesResource($this);
    }

    public function organizationDnsProviders(): OrganizationDnsProvidersResource
    {
        return new OrganizationDnsProvidersResource($this);
    }

    public function organizationGitConnections(): OrganizationGitConnectionsResource
    {
        return new OrganizationGitConnectionsResource($this);
    }

    public function organizationInvitations(): OrganizationInvitationsResource
    {
        return new OrganizationInvitationsResource($this);
    }

    public function organizationMembers(): OrganizationMembersResource
    {
        return new OrganizationMembersResource($this);
    }

    public function organizationSettings(): OrganizationSettingsResource
    {
        return new OrganizationSettingsResource($this);
    }

    public function organizationTransfer(): OrganizationTransferResource
    {
        return new OrganizationTransferResource($this);
    }

    public function organizations(): OrganizationsResource
    {
        return new OrganizationsResource($this);
    }

    public function platformLocations(): PlatformLocationsResource
    {
        return new PlatformLocationsResource($this);
    }

    public function privateNetwork(): PrivateNetworkResource
    {
        return new PrivateNetworkResource($this);
    }

    public function projectPins(): ProjectPinsResource
    {
        return new ProjectPinsResource($this);
    }

    public function projects(): ProjectsResource
    {
        return new ProjectsResource($this);
    }

    public function pushDevices(): PushDevicesResource
    {
        return new PushDevicesResource($this);
    }

    public function realtime(): RealtimeResource
    {
        return new RealtimeResource($this);
    }

    public function search(): SearchResource
    {
        return new SearchResource($this);
    }

    public function security(): SecurityResource
    {
        return new SecurityResource($this);
    }

    public function serviceBackups(): ServiceBackupsResource
    {
        return new ServiceBackupsResource($this);
    }

    public function serviceBindingOutputs(): ServiceBindingOutputsResource
    {
        return new ServiceBindingOutputsResource($this);
    }

    public function serviceBindings(): ServiceBindingsResource
    {
        return new ServiceBindingsResource($this);
    }

    public function services(): ServicesResource
    {
        return new ServicesResource($this);
    }

    public function settings(): SettingsResource
    {
        return new SettingsResource($this);
    }

    public function sshKeys(): SshKeysResource
    {
        return new SshKeysResource($this);
    }

    public function stackCandidates(): StackCandidatesResource
    {
        return new StackCandidatesResource($this);
    }

    public function stackOperations(): StackOperationsResource
    {
        return new StackOperationsResource($this);
    }

    public function stacks(): StacksResource
    {
        return new StacksResource($this);
    }

    public function staticSiteContentDeployments(): StaticSiteContentDeploymentsResource
    {
        return new StaticSiteContentDeploymentsResource($this);
    }

    public function staticSiteContentGrants(): StaticSiteContentGrantsResource
    {
        return new StaticSiteContentGrantsResource($this);
    }

    public function staticSiteContentPublishes(): StaticSiteContentPublishesResource
    {
        return new StaticSiteContentPublishesResource($this);
    }

    public function staticSiteDeployments(): StaticSiteDeploymentsResource
    {
        return new StaticSiteDeploymentsResource($this);
    }

    public function staticSiteDomains(): StaticSiteDomainsResource
    {
        return new StaticSiteDomainsResource($this);
    }

    public function staticSiteSettings(): StaticSiteSettingsResource
    {
        return new StaticSiteSettingsResource($this);
    }

    public function staticSites(): StaticSitesResource
    {
        return new StaticSitesResource($this);
    }

    public function storageFileContents(): StorageFileContentsResource
    {
        return new StorageFileContentsResource($this);
    }

    public function storageFileTrees(): StorageFileTreesResource
    {
        return new StorageFileTreesResource($this);
    }

    public function storageFileUploadParts(): StorageFileUploadPartsResource
    {
        return new StorageFileUploadPartsResource($this);
    }

    public function storageFileUploads(): StorageFileUploadsResource
    {
        return new StorageFileUploadsResource($this);
    }

    public function storageFiles(): StorageFilesResource
    {
        return new StorageFilesResource($this);
    }

    public function storageSettings(): StorageSettingsResource
    {
        return new StorageSettingsResource($this);
    }

    public function support(): SupportResource
    {
        return new SupportResource($this);
    }

    public function supportKb(): SupportKbResource
    {
        return new SupportKbResource($this);
    }

    public function supportPlans(): SupportPlansResource
    {
        return new SupportPlansResource($this);
    }

    public function supportTicketReplies(): SupportTicketRepliesResource
    {
        return new SupportTicketRepliesResource($this);
    }

    public function supportTickets(): SupportTicketsResource
    {
        return new SupportTicketsResource($this);
    }

    public function traffic(): TrafficResource
    {
        return new TrafficResource($this);
    }

    public function tunnels(): TunnelsResource
    {
        return new TunnelsResource($this);
    }

    public function twoFactor(): TwoFactorResource
    {
        return new TwoFactorResource($this);
    }
}
