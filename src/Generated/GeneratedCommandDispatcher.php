<?php

declare(strict_types=1);

namespace Vented\Generated;

use Vented\Data\AppLifecycleData;
use Vented\Data\ApprovalDecisionData;
use Vented\Data\AppStorageSlotsQueryData;
use Vented\Data\BindPaymentMethodData;
use Vented\Data\CancelSubscriptionData;
use Vented\Data\CheckFirewallRulesData;
use Vented\Data\CommitQuoteData;
use Vented\Data\CreateQuoteData;
use Vented\Data\InstallOriginCertificateData;
use Vented\Data\PublishSiteFilesData;
use Vented\Data\RequestEnvironmentMoveData;
use Vented\Data\RestoreServiceData;
use Vented\Data\StoreActionRunData;
use Vented\Data\StoreApiTokenData;
use Vented\Data\StoreAppBindingData;
use Vented\Data\StoreAppData;
use Vented\Data\StoreApprovalDeviceData;
use Vented\Data\StoreBackupData;
use Vented\Data\StoreBindingData;
use Vented\Data\StoreBlockStorageData;
use Vented\Data\StoreBuildConfigData;
use Vented\Data\StoreBuildGroupData;
use Vented\Data\StoreBuildTriggerData;
use Vented\Data\StoreCertificateData;
use Vented\Data\StoreDeployData;
use Vented\Data\StoreEnvironmentSshKeyData;
use Vented\Data\StoreFileData;
use Vented\Data\StoreFileUploadData;
use Vented\Data\StoreFirewallRulesetData;
use Vented\Data\StoreGitRepositoryData;
use Vented\Data\StoreGitSyncResolutionData;
use Vented\Data\StoreInviteData;
use Vented\Data\StoreManagedStackCandidatesData;
use Vented\Data\StoreManagedStackData;
use Vented\Data\StoreManagedStackOperationData;
use Vented\Data\StoreObjectStorageData;
use Vented\Data\StoreOrganizationData;
use Vented\Data\StoreOrganizationInviteData;
use Vented\Data\StoreProjectData;
use Vented\Data\StorePushDeviceData;
use Vented\Data\StoreRecordData;
use Vented\Data\StoreReplyData;
use Vented\Data\StoreServiceData;
use Vented\Data\StoreSiteContentGrantData;
use Vented\Data\StoreSiteDeploymentData;
use Vented\Data\StoreSshKeyData;
use Vented\Data\StoreTicketData;
use Vented\Data\StoreTunnelData;
use Vented\Data\StoreZoneData;
use Vented\Data\SyncZoneDnsRecordsData;
use Vented\Data\TransferOrganizationData;
use Vented\Data\UpdateAccessData;
use Vented\Data\UpdateAccountSettingsData;
use Vented\Data\UpdateApiTokenData;
use Vented\Data\UpdateAppBindingData;
use Vented\Data\UpdateAppData;
use Vented\Data\UpdateBindingProxyData;
use Vented\Data\UpdateBindingPurposeData;
use Vented\Data\UpdateBindingTlsData;
use Vented\Data\UpdateBlockStorageData;
use Vented\Data\UpdateBuildConfigData;
use Vented\Data\UpdateBuildGroupData;
use Vented\Data\UpdateBuildTriggerData;
use Vented\Data\UpdateCertificateData;
use Vented\Data\UpdateDeployData;
use Vented\Data\UpdateErrorPagesData;
use Vented\Data\UpdateFileContentData;
use Vented\Data\UpdateFileData;
use Vented\Data\UpdateFileUploadData;
use Vented\Data\UpdateFirewallData;
use Vented\Data\UpdateFirewallRulesetData;
use Vented\Data\UpdateFlowData;
use Vented\Data\UpdateGitSyncData;
use Vented\Data\UpdateManagedStackData;
use Vented\Data\UpdateManagedStackOperationData;
use Vented\Data\UpdateOnboardingData;
use Vented\Data\UpdateOrganizationData;
use Vented\Data\UpdateOrganizationMemberData;
use Vented\Data\UpdatePrivateNetworkData;
use Vented\Data\UpdateProjectMemberData;
use Vented\Data\UpdateProjectSettingsData;
use Vented\Data\UpdateRecordData;
use Vented\Data\UpdateReplyData;
use Vented\Data\UpdateServiceData;
use Vented\Data\UpdateStaticSiteData;
use Vented\Data\UpdateStorageSettingsData;
use Vented\Data\UpdateZoneAopData;
use Vented\Data\UpdateZoneCachePurgeData;
use Vented\Data\UpdateZoneData;
use Vented\Data\UpdateZoneEdgeSettingsData;
use Vented\Results\BinaryResult;
use Vented\Results\CollectionResult;
use Vented\Results\NoContentResult;
use Vented\Results\PaginatedResult;
use Vented\Results\ResourceResult;
use Vented\Vented;

final class GeneratedCommandDispatcher
{
    /**
     * @param  array<string, string>  $path
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $query
     * @return ResourceResult<mixed>|CollectionResult<mixed>|PaginatedResult<mixed>|NoContentResult|BinaryResult
     */
    public static function dispatch(string $operationId, Vented $client, array $path, array $data, array $query): ResourceResult|CollectionResult|PaginatedResult|NoContentResult|BinaryResult
    {
        return match ($operationId) {
            'account.ai-agents.index' => $client->aiAgents()->list(
                query: $query,
            ),
            'account.api-tokens.current' => $client->apiTokens()->current(
                query: $query,
            ),
            'account.api-tokens.destroy' => $client->apiTokens()->delete(
                token: self::stringPath($path, 'token'),
                query: $query,
            ),
            'account.api-tokens.index' => $client->apiTokens()->list(
                query: $query,
            ),
            'account.api-tokens.rotate' => $client->apiTokens()->rotate(
                token: self::stringPath($path, 'token'),
                query: $query,
            ),
            'account.api-tokens.store' => $client->apiTokens()->create(
                data: StoreApiTokenData::fromArray($data),
                query: $query,
            ),
            'account.api-tokens.update' => $client->apiTokens()->update(
                token: self::stringPath($path, 'token'),
                data: UpdateApiTokenData::fromArray($data),
                query: $query,
            ),
            'account.approval-devices.decisions.store' => $client->approvalDeviceDecisions()->create(
                device: self::stringPath($path, 'device'),
                data: ApprovalDecisionData::fromArray($data),
                query: $query,
            ),
            'account.approval-devices.destroy' => $client->approvalDevices()->delete(
                device: self::stringPath($path, 'device'),
                query: $query,
            ),
            'account.approval-devices.show' => $client->approvalDevices()->find(
                device: self::stringPath($path, 'device'),
                query: $query,
            ),
            'account.approval-devices.store' => $client->approvalDevices()->create(
                data: StoreApprovalDeviceData::fromArray($data),
                query: $query,
            ),
            'account.apps.index' => $client->accountApps()->list(
                query: $query,
            ),
            'account.flows.destroy' => $client->flows()->delete(
                flow: self::stringPath($path, 'flow'),
                query: $query,
            ),
            'account.flows.runs.store' => $client->flowRuns()->create(
                flow: self::stringPath($path, 'flow'),
                query: $query,
            ),
            'account.flows.show' => $client->flows()->find(
                flow: self::stringPath($path, 'flow'),
                query: $query,
            ),
            'account.flows.update' => $client->flows()->update(
                flow: self::stringPath($path, 'flow'),
                data: UpdateFlowData::fromArray($data),
                query: $query,
            ),
            'account.getting-started.show' => $client->gettingStarted()->find(
                query: $query,
            ),
            'account.getting-started.update' => $client->gettingStarted()->update(
                data: UpdateOnboardingData::fromArray($data),
                query: $query,
            ),
            'account.organizations.destroy' => $client->organizations()->delete(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.dns-providers.index' => $client->organizationDnsProviders()->list(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.git-connections.index' => $client->organizationGitConnections()->list(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.index' => $client->organizations()->list(
                query: $query,
            ),
            'account.organizations.invitations.destroy' => $client->organizationInvitations()->delete(
                organization: self::stringPath($path, 'organization'),
                invitation: self::stringPath($path, 'invitation'),
                query: $query,
            ),
            'account.organizations.invitations.store' => $client->organizationInvitations()->create(
                organization: self::stringPath($path, 'organization'),
                data: StoreOrganizationInviteData::fromArray($data),
                query: $query,
            ),
            'account.organizations.members.destroy' => $client->organizationMembers()->delete(
                organization: self::stringPath($path, 'organization'),
                member: self::stringPath($path, 'member'),
                query: $query,
            ),
            'account.organizations.members.index' => $client->organizationMembers()->list(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.members.update' => $client->organizationMembers()->update(
                organization: self::stringPath($path, 'organization'),
                member: self::stringPath($path, 'member'),
                data: UpdateOrganizationMemberData::fromArray($data),
                query: $query,
            ),
            'account.organizations.settings' => $client->organizations()->settings(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.show' => $client->organizations()->find(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.store' => $client->organizations()->create(
                data: StoreOrganizationData::fromArray($data),
                query: $query,
            ),
            'account.organizations.transfer' => $client->organizations()->transfer(
                organization: self::stringPath($path, 'organization'),
                data: TransferOrganizationData::fromArray($data),
                query: $query,
            ),
            'account.organizations.transfer.accept' => $client->organizationTransfer()->accept(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.transfer.cancel' => $client->organizationTransfer()->cancel(
                organization: self::stringPath($path, 'organization'),
                query: $query,
            ),
            'account.organizations.update' => $client->organizations()->update(
                organization: self::stringPath($path, 'organization'),
                data: UpdateOrganizationData::fromArray($data),
                query: $query,
            ),
            'account.overview' => $client->account()->find(
                query: $query,
            ),
            'account.push-devices.destroy' => $client->pushDevices()->delete(
                device: self::stringPath($path, 'device'),
                query: $query,
            ),
            'account.push-devices.store' => $client->pushDevices()->create(
                data: StorePushDeviceData::fromArray($data),
                query: $query,
            ),
            'account.settings.show' => $client->accountSettings()->get(
                query: $query,
            ),
            'account.settings.update' => $client->accountSettings()->update(
                data: UpdateAccountSettingsData::fromArray($data),
                query: $query,
            ),
            'account.ssh-keys.destroy' => $client->accountSshKeys()->delete(
                key: self::stringPath($path, 'key'),
                query: $query,
            ),
            'account.ssh-keys.index' => $client->accountSshKeys()->list(
                query: $query,
            ),
            'account.ssh-keys.store' => $client->accountSshKeys()->create(
                data: StoreSshKeyData::fromArray($data),
                query: $query,
            ),
            'account.two-factor.show' => $client->twoFactor()->find(
                query: $query,
            ),
            'billing.invoices.download' => $client->accountInvoices()->download(
                invoice: self::stringPath($path, 'invoice'),
                query: $query,
            ),
            'billing.invoices.index' => $client->accountInvoices()->list(
                query: $query,
            ),
            'billing.overview' => $client->accountBilling()->get(
                query: $query,
            ),
            'kb.search.index' => $client->kbSearch()->list(
                query: $query,
            ),
            'notifications.index' => $client->notifications()->list(
                query: $query,
            ),
            'notifications.read' => $client->notifications()->read(
                notification: self::stringPath($path, 'notification'),
                query: $query,
            ),
            'notifications.read-all' => $client->notifications()->readAll(
                query: $query,
            ),
            'platform-locations.index' => $client->platformLocations()->list(
                query: $query,
            ),
            'projects.access.show' => $client->access()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.access.sign-ins.index' => $client->accessSignIns()->list(
                project: self::stringPath($path, 'project'),
                accessPolicy: self::stringPath($path, 'accessPolicy'),
                query: $query,
            ),
            'projects.access.sign-outs.store' => $client->accessSignOuts()->create(
                project: self::stringPath($path, 'project'),
                accessPolicy: self::stringPath($path, 'accessPolicy'),
                query: $query,
            ),
            'projects.access.update' => $client->access()->update(
                project: self::stringPath($path, 'project'),
                data: UpdateAccessData::fromArray($data),
                query: $query,
            ),
            'projects.activity.index' => $client->activity()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.apps.action-runs.destroy' => $client->appActionRuns()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                run: self::stringPath($path, 'run'),
                query: $query,
            ),
            'projects.apps.action-runs.index' => $client->appActionRuns()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.action-runs.show' => $client->appActionRuns()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                run: self::stringPath($path, 'run'),
                query: $query,
            ),
            'projects.apps.action-runs.store' => $client->appActionRuns()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: StoreActionRunData::fromArray($data),
                query: $query,
            ),
            'projects.apps.bindings' => $client->appBindings()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.bindings.destroy' => $client->appBindings()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.apps.bindings.rotate' => $client->appBindings()->rotate(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.apps.bindings.store' => $client->appBindings()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: StoreBindingData::fromArray($data),
                query: $query,
            ),
            'projects.apps.bindings.update' => $client->appBindings()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                binding: self::stringPath($path, 'binding'),
                data: UpdateBindingPurposeData::fromArray($data),
                query: $query,
            ),
            'projects.apps.configuration' => $client->apps()->configuration(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.deploy' => $client->appDeploy()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.destroy' => $client->apps()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.domains' => $client->appDomains()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.index' => $client->apps()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.apps.logs' => $client->appLogs()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.restart' => $client->apps()->restart(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: AppLifecycleData::fromArray($data),
                query: $query,
            ),
            'projects.apps.security' => $client->apps()->security(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.security.findings.not-malware' => $client->appSecurityFindings()->notMalware(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                finding: self::stringPath($path, 'finding'),
                query: $query,
            ),
            'projects.apps.security.findings.quarantine' => $client->appSecurityFindings()->quarantine(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                finding: self::stringPath($path, 'finding'),
                query: $query,
            ),
            'projects.apps.security.findings.restore' => $client->appSecurityFindings()->restore(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                finding: self::stringPath($path, 'finding'),
                query: $query,
            ),
            'projects.apps.security.refresh' => $client->appSecurity()->refresh(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.setup' => $client->apps()->setup(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.show' => $client->apps()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.sleep' => $client->apps()->sleep(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.start' => $client->apps()->start(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: AppLifecycleData::fromArray($data),
                query: $query,
            ),
            'projects.apps.stop' => $client->apps()->stop(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: AppLifecycleData::fromArray($data),
                query: $query,
            ),
            'projects.apps.storage' => $client->apps()->storage(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.storage-slots' => $client->apps()->storageSlots(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: AppStorageSlotsQueryData::fromArray($data),
                query: $query,
            ),
            'projects.apps.store' => $client->apps()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreAppData::fromArray($data),
                query: $query,
            ),
            'projects.apps.terminal' => $client->apps()->terminal(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.traffic' => $client->apps()->traffic(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.apps.update' => $client->apps()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                data: UpdateAppData::fromArray($data),
                query: $query,
            ),
            'projects.apps.wake' => $client->apps()->wake(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                app: self::stringPath($path, 'app'),
                query: $query,
            ),
            'projects.backups.destroy' => $client->backups()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                backup: self::stringPath($path, 'backup'),
                query: $query,
            ),
            'projects.backups.index' => $client->backups()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.backups.store' => $client->backups()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreBackupData::fromArray($data),
                query: $query,
            ),
            'projects.billing.cancellations.store' => $client->billingCancellations()->create(
                project: self::stringPath($path, 'project'),
                data: CancelSubscriptionData::fromArray($data),
                query: $query,
            ),
            'projects.billing.changes.store' => $client->billingChanges()->create(
                project: self::stringPath($path, 'project'),
                data: CommitQuoteData::fromArray($data),
                query: $query,
            ),
            'projects.billing.invoices.confirmations.store' => $client->billingInvoiceConfirmations()->create(
                project: self::stringPath($path, 'project'),
                invoice: self::stringPath($path, 'invoice'),
                query: $query,
            ),
            'projects.billing.invoices.download' => $client->billingInvoices()->download(
                project: self::stringPath($path, 'project'),
                invoice: self::stringPath($path, 'invoice'),
                query: $query,
            ),
            'projects.billing.invoices.show' => $client->billingInvoices()->find(
                project: self::stringPath($path, 'project'),
                invoice: self::stringPath($path, 'invoice'),
                query: $query,
            ),
            'projects.billing.operations.confirmations.store' => $client->billingOperationConfirmations()->create(
                project: self::stringPath($path, 'project'),
                operation: self::stringPath($path, 'operation'),
                query: $query,
            ),
            'projects.billing.operations.show' => $client->billingOperations()->find(
                project: self::stringPath($path, 'project'),
                operation: self::stringPath($path, 'operation'),
                query: $query,
            ),
            'projects.billing.payment-methods.store' => $client->billingPaymentMethods()->create(
                project: self::stringPath($path, 'project'),
                data: BindPaymentMethodData::fromArray($data),
                query: $query,
            ),
            'projects.billing.quotes.store' => $client->billingQuotes()->create(
                project: self::stringPath($path, 'project'),
                data: CreateQuoteData::fromArray($data),
                query: $query,
            ),
            'projects.billing.setup-intents.store' => $client->billingSetupIntents()->create(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.billing.show' => $client->billing()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.block-storages.backups' => $client->blockStorageBackups()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.block-storages.destroy' => $client->blockStorages()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.block-storages.erase' => $client->blockStorages()->erase(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.block-storages.index' => $client->blockStorages()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.block-storages.show' => $client->blockStorages()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.block-storages.store' => $client->blockStorages()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreBlockStorageData::fromArray($data),
                query: $query,
            ),
            'projects.block-storages.update' => $client->blockStorages()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                data: UpdateBlockStorageData::fromArray($data),
                query: $query,
            ),
            'projects.buckets.access' => $client->bucketAccess()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                bucket: self::stringPath($path, 'bucket'),
                query: $query,
            ),
            'projects.buckets.destroy' => $client->buckets()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                bucket: self::stringPath($path, 'bucket'),
                query: $query,
            ),
            'projects.buckets.index' => $client->buckets()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.buckets.show' => $client->buckets()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                bucket: self::stringPath($path, 'bucket'),
                query: $query,
            ),
            'projects.buckets.store' => $client->buckets()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreServiceData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.builds.index' => $client->buildConfigBuilds()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.destroy' => $client->buildConfigs()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.git-sync.pushes.store' => $client->buildConfigGitSyncPushes()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.git-sync.resets.store' => $client->buildConfigGitSyncResets()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.git-sync.resolutions.store' => $client->buildConfigGitSyncResolutions()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                data: StoreGitSyncResolutionData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.git-sync.show' => $client->buildConfigGitSync()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.git-sync.update' => $client->buildConfigGitSync()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                data: UpdateGitSyncData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.index' => $client->buildConfigs()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.build-configs.show' => $client->buildConfigs()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.store' => $client->buildConfigs()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreBuildConfigData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.triggers.destroy' => $client->buildConfigTriggers()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                deployTrigger: self::stringPath($path, 'deployTrigger'),
                query: $query,
            ),
            'projects.build-configs.triggers.index' => $client->buildConfigTriggers()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                query: $query,
            ),
            'projects.build-configs.triggers.store' => $client->buildConfigTriggers()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                data: StoreBuildTriggerData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.triggers.update' => $client->buildConfigTriggers()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                deployTrigger: self::stringPath($path, 'deployTrigger'),
                data: UpdateBuildTriggerData::fromArray($data),
                query: $query,
            ),
            'projects.build-configs.update' => $client->buildConfigs()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildConfig: self::stringPath($path, 'buildConfig'),
                data: UpdateBuildConfigData::fromArray($data),
                query: $query,
            ),
            'projects.build-groups.destroy' => $client->buildGroups()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildGroup: self::stringPath($path, 'buildGroup'),
                query: $query,
            ),
            'projects.build-groups.store' => $client->buildGroups()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreBuildGroupData::fromArray($data),
                query: $query,
            ),
            'projects.build-groups.update' => $client->buildGroups()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                buildGroup: self::stringPath($path, 'buildGroup'),
                data: UpdateBuildGroupData::fromArray($data),
                query: $query,
            ),
            'projects.builds.output.index' => $client->buildOutput()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                build: self::stringPath($path, 'build'),
                query: $query,
            ),
            'projects.deploys.index' => $client->deploys()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.deploys.store' => $client->deploys()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreDeployData::fromArray($data),
                query: $query,
            ),
            'projects.deploys.update' => $client->deploys()->cancel(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                deploy: self::stringPath($path, 'deploy'),
                data: UpdateDeployData::fromArray($data),
                query: $query,
            ),
            'projects.destroy' => $client->projects()->delete(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.developers.index' => $client->developers()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.developers.repositories' => $client->developerRepositories()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.developers.repositories.store' => $client->developerRepositories()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreGitRepositoryData::fromArray($data),
                query: $query,
            ),
            'projects.dns.certificates.bindings.destroy' => $client->dnsCertificateBindings()->delete(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.dns.certificates.bindings.update' => $client->dnsCertificateBindings()->update(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.dns.certificates.destroy' => $client->dnsCertificates()->delete(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                query: $query,
            ),
            'projects.dns.certificates.index' => $client->dnsCertificates()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.dns.certificates.rotate' => $client->dnsCertificates()->rotate(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                query: $query,
            ),
            'projects.dns.certificates.show' => $client->dnsCertificates()->find(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                query: $query,
            ),
            'projects.dns.certificates.store' => $client->dnsCertificates()->create(
                project: self::stringPath($path, 'project'),
                data: StoreCertificateData::fromArray($data),
                query: $query,
            ),
            'projects.dns.certificates.update' => $client->dnsCertificates()->update(
                project: self::stringPath($path, 'project'),
                certificate: self::stringPath($path, 'certificate'),
                data: UpdateCertificateData::fromArray($data),
                query: $query,
            ),
            'projects.dns.provider-detect.index' => $client->dnsProviderDetect()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.dns.subdomains.index' => $client->dnsSubdomains()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.dns.zones.aop.update' => $client->dnsZoneAop()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: UpdateZoneAopData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.bindings.conflicts' => $client->dnsZoneBindings()->conflicts(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.bindings.destroy' => $client->dnsZoneBindings()->delete(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.dns.zones.bindings.index' => $client->dnsZoneBindings()->list(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.bindings.proxy.update' => $client->dnsZoneBindingProxy()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                binding: self::stringPath($path, 'binding'),
                data: UpdateBindingProxyData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.bindings.store' => $client->dnsZoneBindings()->create(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: StoreAppBindingData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.bindings.tls.update' => $client->dnsZoneBindingTls()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                binding: self::stringPath($path, 'binding'),
                data: UpdateBindingTlsData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.bindings.update' => $client->dnsZoneBindings()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                binding: self::stringPath($path, 'binding'),
                data: UpdateAppBindingData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.cache-purge-setting.update' => $client->dnsZoneCachePurgeSetting()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: UpdateZoneCachePurgeData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.destroy' => $client->dnsZones()->delete(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.export' => $client->dnsZones()->export(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.index' => $client->dnsZones()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.dns.zones.origin-certificate.store' => $client->dnsZoneOriginCertificate()->create(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: InstallOriginCertificateData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.provider.edge-settings.show' => $client->dnsZoneProviderEdgeSettings()->find(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.provider.edge-settings.update' => $client->dnsZoneProviderEdgeSettings()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: UpdateZoneEdgeSettingsData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.provider.plan' => $client->dnsZoneProviderPlan()->list(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.provider.sync' => $client->dnsZoneProvider()->sync(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: SyncZoneDnsRecordsData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.purge-cache.store' => $client->dnsZonePurgeCache()->create(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.records.destroy' => $client->dnsZoneRecords()->delete(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                record: self::stringPath($path, 'record'),
                query: $query,
            ),
            'projects.dns.zones.records.index' => $client->dnsZoneRecords()->list(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.records.store' => $client->dnsZoneRecords()->create(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: StoreRecordData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.records.update' => $client->dnsZoneRecords()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                record: self::stringPath($path, 'record'),
                data: UpdateRecordData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.show' => $client->dnsZones()->find(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.status' => $client->dnsZones()->status(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                query: $query,
            ),
            'projects.dns.zones.store' => $client->dnsZones()->create(
                project: self::stringPath($path, 'project'),
                data: StoreZoneData::fromArray($data),
                query: $query,
            ),
            'projects.dns.zones.update' => $client->dnsZones()->update(
                project: self::stringPath($path, 'project'),
                zone: self::stringPath($path, 'zone'),
                data: UpdateZoneData::fromArray($data),
                query: $query,
            ),
            'projects.email.domains.access' => $client->emailDomainAccess()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                sendingDomain: self::stringPath($path, 'sendingDomain'),
                query: $query,
            ),
            'projects.email.domains.destroy' => $client->emailDomains()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                sendingDomain: self::stringPath($path, 'sendingDomain'),
                query: $query,
            ),
            'projects.email.domains.index' => $client->emailDomains()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.email.domains.logs' => $client->emailDomainLogs()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                sendingDomain: self::stringPath($path, 'sendingDomain'),
                query: $query,
            ),
            'projects.email.domains.show' => $client->emailDomains()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                sendingDomain: self::stringPath($path, 'sendingDomain'),
                query: $query,
            ),
            'projects.email.domains.store' => $client->emailDomains()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreServiceData::fromArray($data),
                query: $query,
            ),
            'projects.error-pages.show' => $client->errorPages()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.error-pages.update' => $client->errorPages()->update(
                project: self::stringPath($path, 'project'),
                data: UpdateErrorPagesData::fromArray($data),
                query: $query,
            ),
            'projects.firewall.ip-filtering.show' => $client->firewallIpFiltering()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.firewall.rule-checks.store' => $client->firewallRuleChecks()->create(
                project: self::stringPath($path, 'project'),
                data: CheckFirewallRulesData::fromArray($data),
                query: $query,
            ),
            'projects.firewall.rulesets.destroy' => $client->firewallRulesets()->delete(
                project: self::stringPath($path, 'project'),
                firewallRuleset: self::stringPath($path, 'firewallRuleset'),
                query: $query,
            ),
            'projects.firewall.rulesets.index' => $client->firewallRulesets()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.firewall.rulesets.show' => $client->firewallRulesets()->find(
                project: self::stringPath($path, 'project'),
                firewallRuleset: self::stringPath($path, 'firewallRuleset'),
                query: $query,
            ),
            'projects.firewall.rulesets.store' => $client->firewallRulesets()->create(
                project: self::stringPath($path, 'project'),
                data: StoreFirewallRulesetData::fromArray($data),
                query: $query,
            ),
            'projects.firewall.rulesets.update' => $client->firewallRulesets()->update(
                project: self::stringPath($path, 'project'),
                firewallRuleset: self::stringPath($path, 'firewallRuleset'),
                data: UpdateFirewallRulesetData::fromArray($data),
                query: $query,
            ),
            'projects.firewall.show' => $client->firewall()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.firewall.update' => $client->firewall()->update(
                project: self::stringPath($path, 'project'),
                data: UpdateFirewallData::fromArray($data),
                query: $query,
            ),
            'projects.framework-detection.show' => $client->frameworkDetection()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.git-connections.branches' => $client->gitConnectionBranches()->list(
                project: self::stringPath($path, 'project'),
                gitConnection: self::stringPath($path, 'gitConnection'),
                query: $query,
            ),
            'projects.git-connections.framework' => $client->gitConnections()->framework(
                project: self::stringPath($path, 'project'),
                gitConnection: self::stringPath($path, 'gitConnection'),
                query: $query,
            ),
            'projects.git-connections.repositories' => $client->gitConnectionRepositories()->list(
                project: self::stringPath($path, 'project'),
                gitConnection: self::stringPath($path, 'gitConnection'),
                query: $query,
            ),
            'projects.git-repositories.host-key.trust' => $client->gitRepositoryHostKey()->trust(
                project: self::stringPath($path, 'project'),
                gitRepository: self::stringPath($path, 'gitRepository'),
                query: $query,
            ),
            'projects.index' => $client->projects()->list(
                query: $query,
            ),
            'projects.location-moves.cancel' => $client->locationMoves()->cancel(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                move: self::stringPath($path, 'move'),
                query: $query,
            ),
            'projects.location-moves.preflight' => $client->locationMoves()->preflight(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.location-moves.store' => $client->locationMoves()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: RequestEnvironmentMoveData::fromArray($data),
                query: $query,
            ),
            'projects.members.destroy' => $client->members()->delete(
                project: self::stringPath($path, 'project'),
                member: self::stringPath($path, 'member'),
                query: $query,
            ),
            'projects.members.index' => $client->members()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.members.invitations.destroy' => $client->memberInvitations()->delete(
                project: self::stringPath($path, 'project'),
                invitation: self::stringPath($path, 'invitation'),
                query: $query,
            ),
            'projects.members.invitations.index' => $client->memberInvitations()->list(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.members.invitations.store' => $client->memberInvitations()->create(
                project: self::stringPath($path, 'project'),
                data: StoreInviteData::fromArray($data),
                query: $query,
            ),
            'projects.members.update' => $client->members()->update(
                project: self::stringPath($path, 'project'),
                member: self::stringPath($path, 'member'),
                data: UpdateProjectMemberData::fromArray($data),
                query: $query,
            ),
            'projects.object-storages.backups' => $client->objectStorageBackups()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.object-storages.destroy' => $client->objectStorages()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.object-storages.index' => $client->objectStorages()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.object-storages.show' => $client->objectStorages()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.object-storages.store' => $client->objectStorages()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreObjectStorageData::fromArray($data),
                query: $query,
            ),
            'projects.overview' => $client->projects()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.pin.destroy' => $client->projectPins()->delete(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.pin.store' => $client->projectPins()->create(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.private-network.destroy' => $client->privateNetwork()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.private-network.show' => $client->privateNetwork()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.private-network.update' => $client->privateNetwork()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: UpdatePrivateNetworkData::fromArray($data),
                query: $query,
            ),
            'projects.security.refresh' => $client->security()->refresh(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.security.show' => $client->security()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.services.backups' => $client->serviceBackups()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.bindings' => $client->serviceBindings()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.bindings.destroy' => $client->serviceBindings()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.services.bindings.outputs' => $client->serviceBindings()->outputs(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.services.bindings.rotate' => $client->serviceBindings()->rotate(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                binding: self::stringPath($path, 'binding'),
                query: $query,
            ),
            'projects.services.bindings.store' => $client->serviceBindings()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                data: StoreBindingData::fromArray($data),
                query: $query,
            ),
            'projects.services.bindings.update' => $client->serviceBindings()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                binding: self::stringPath($path, 'binding'),
                data: UpdateBindingPurposeData::fromArray($data),
                query: $query,
            ),
            'projects.services.configuration' => $client->services()->configuration(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.destroy' => $client->services()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.index' => $client->services()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.services.outputs' => $client->services()->outputs(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.restore' => $client->services()->restore(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                data: RestoreServiceData::fromArray($data),
                query: $query,
            ),
            'projects.services.show' => $client->services()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                query: $query,
            ),
            'projects.services.store' => $client->services()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreServiceData::fromArray($data),
                query: $query,
            ),
            'projects.services.update' => $client->services()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                service: self::stringPath($path, 'service'),
                data: UpdateServiceData::fromArray($data),
                query: $query,
            ),
            'projects.settings.show' => $client->settings()->find(
                project: self::stringPath($path, 'project'),
                query: $query,
            ),
            'projects.settings.update' => $client->settings()->update(
                project: self::stringPath($path, 'project'),
                data: UpdateProjectSettingsData::fromArray($data),
                query: $query,
            ),
            'projects.ssh-keys.destroy' => $client->sshKeys()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                sshKey: self::stringPath($path, 'sshKey'),
                query: $query,
            ),
            'projects.ssh-keys.index' => $client->sshKeys()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.ssh-keys.store' => $client->sshKeys()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreEnvironmentSshKeyData::fromArray($data),
                query: $query,
            ),
            'projects.stack-candidates.store' => $client->stackCandidates()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreManagedStackCandidatesData::fromArray($data),
                query: $query,
            ),
            'projects.stack-operations.store' => $client->stackOperations()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreManagedStackOperationData::fromArray($data),
                query: $query,
            ),
            'projects.stack-operations.update' => $client->stackOperations()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                operation: self::stringPath($path, 'operation'),
                data: UpdateManagedStackOperationData::fromArray($data),
                query: $query,
            ),
            'projects.stacks.destroy' => $client->stacks()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                stack: self::stringPath($path, 'stack'),
                query: $query,
            ),
            'projects.stacks.index' => $client->stacks()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.stacks.show' => $client->stacks()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                stack: self::stringPath($path, 'stack'),
                query: $query,
            ),
            'projects.stacks.store' => $client->stacks()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreManagedStackData::fromArray($data),
                query: $query,
            ),
            'projects.stacks.update' => $client->stacks()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                stack: self::stringPath($path, 'stack'),
                data: UpdateManagedStackData::fromArray($data),
                query: $query,
            ),
            'projects.static-sites.content.deployments.store' => $client->staticSiteContentDeployments()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                data: StoreSiteDeploymentData::fromArray($data),
                query: $query,
            ),
            'projects.static-sites.content.grants.store' => $client->staticSiteContentGrants()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                data: StoreSiteContentGrantData::fromArray($data),
                query: $query,
            ),
            'projects.static-sites.content.publishes.store' => $client->staticSiteContentPublishes()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                data: PublishSiteFilesData::fromArray($data),
                query: $query,
            ),
            'projects.static-sites.deployments' => $client->staticSiteDeployments()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                query: $query,
            ),
            'projects.static-sites.destroy' => $client->staticSites()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                query: $query,
            ),
            'projects.static-sites.domains' => $client->staticSiteDomains()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                query: $query,
            ),
            'projects.static-sites.index' => $client->staticSites()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.static-sites.settings' => $client->staticSites()->settings(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                query: $query,
            ),
            'projects.static-sites.show' => $client->staticSites()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                query: $query,
            ),
            'projects.static-sites.store' => $client->staticSites()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreServiceData::fromArray($data),
                query: $query,
            ),
            'projects.static-sites.update' => $client->staticSites()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                staticSite: self::stringPath($path, 'staticSite'),
                data: UpdateStaticSiteData::fromArray($data),
                query: $query,
            ),
            'projects.storage-settings.show' => $client->storageSettings()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.storage-settings.update' => $client->storageSettings()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: UpdateStorageSettingsData::fromArray($data),
                query: $query,
            ),
            'projects.storages.file-contents.show' => $client->storageFileContents()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                query: $query,
            ),
            'projects.storages.file-contents.update' => $client->storageFileContents()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                data: UpdateFileContentData::fromArray($data),
                query: $query,
            ),
            'projects.storages.file-trees.index' => $client->storageFileTrees()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.storages.file-uploads.destroy' => $client->storageFileUploads()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                upload: self::stringPath($path, 'upload'),
                query: $query,
            ),
            'projects.storages.file-uploads.parts.update' => $client->storageFileUploadParts()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                upload: self::stringPath($path, 'upload'),
                part: self::stringPath($path, 'part'),
                query: $query,
            ),
            'projects.storages.file-uploads.show' => $client->storageFileUploads()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                upload: self::stringPath($path, 'upload'),
                query: $query,
            ),
            'projects.storages.file-uploads.store' => $client->storageFileUploads()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                data: StoreFileUploadData::fromArray($data),
                query: $query,
            ),
            'projects.storages.file-uploads.update' => $client->storageFileUploads()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                upload: self::stringPath($path, 'upload'),
                data: UpdateFileUploadData::fromArray($data),
                query: $query,
            ),
            'projects.storages.files.destroy' => $client->storageFiles()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                query: $query,
            ),
            'projects.storages.files.download' => $client->storageFiles()->download(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                query: $query,
            ),
            'projects.storages.files.index' => $client->storageFiles()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                query: $query,
            ),
            'projects.storages.files.show' => $client->storageFiles()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                query: $query,
            ),
            'projects.storages.files.store' => $client->storageFiles()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                data: StoreFileData::fromArray($data),
                query: $query,
            ),
            'projects.storages.files.update' => $client->storageFiles()->update(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                storage: self::stringPath($path, 'storage'),
                file: self::stringPath($path, 'file'),
                data: UpdateFileData::fromArray($data),
                query: $query,
            ),
            'projects.store' => $client->projects()->create(
                data: StoreProjectData::fromArray($data),
                query: $query,
            ),
            'projects.traffic.show' => $client->traffic()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.tunnels.agent-setup' => $client->tunnels()->agentSetup(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.tunnels.destroy' => $client->tunnels()->delete(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                tunnel: self::stringPath($path, 'tunnel'),
                query: $query,
            ),
            'projects.tunnels.index' => $client->tunnels()->list(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                query: $query,
            ),
            'projects.tunnels.show' => $client->tunnels()->find(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                tunnel: self::stringPath($path, 'tunnel'),
                query: $query,
            ),
            'projects.tunnels.start' => $client->tunnels()->start(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                tunnel: self::stringPath($path, 'tunnel'),
                query: $query,
            ),
            'projects.tunnels.stop' => $client->tunnels()->stop(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                tunnel: self::stringPath($path, 'tunnel'),
                query: $query,
            ),
            'projects.tunnels.store' => $client->tunnels()->create(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                data: StoreTunnelData::fromArray($data),
                query: $query,
            ),
            'projects.tunnels.tunnel-agent-setup' => $client->tunnels()->tunnelAgentSetup(
                project: self::stringPath($path, 'project'),
                environment: self::stringPath($path, 'environment'),
                tunnel: self::stringPath($path, 'tunnel'),
                query: $query,
            ),
            'realtime.show' => $client->realtime()->get(
                query: $query,
            ),
            'search.index' => $client->search()->list(
                query: $query,
            ),
            'support.kb.index' => $client->supportKb()->list(
                query: $query,
            ),
            'support.kb.show' => $client->supportKb()->find(
                article: self::stringPath($path, 'article'),
                query: $query,
            ),
            'support.overview' => $client->support()->find(
                query: $query,
            ),
            'support.plans' => $client->supportPlans()->list(
                query: $query,
            ),
            'support.tickets.create' => $client->supportTickets()->formOptions(
                query: $query,
            ),
            'support.tickets.index' => $client->supportTickets()->list(
                query: $query,
            ),
            'support.tickets.replies.destroy' => $client->supportTicketReplies()->delete(
                ticket: self::stringPath($path, 'ticket'),
                reply: self::stringPath($path, 'reply'),
                query: $query,
            ),
            'support.tickets.replies.store' => $client->supportTicketReplies()->create(
                ticket: self::stringPath($path, 'ticket'),
                data: StoreReplyData::fromArray($data),
                query: $query,
            ),
            'support.tickets.replies.update' => $client->supportTicketReplies()->update(
                ticket: self::stringPath($path, 'ticket'),
                reply: self::stringPath($path, 'reply'),
                data: UpdateReplyData::fromArray($data),
                query: $query,
            ),
            'support.tickets.show' => $client->supportTickets()->find(
                ticket: self::stringPath($path, 'ticket'),
                query: $query,
            ),
            'support.tickets.store' => $client->supportTickets()->create(
                data: StoreTicketData::fromArray($data),
                query: $query,
            ),
            default => throw new \InvalidArgumentException("Unknown generated Vented operation [\{$operationId}]."),
        };
    }

    /** @param array<string, string> $path */
    private static function stringPath(array $path, string $name): string
    {
        return $path[$name] ?? throw new \InvalidArgumentException("Missing path parameter [\{$name}].");
    }
}
