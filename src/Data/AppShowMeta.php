<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppShowMeta
{
    /**
     * @param  list<AppActivityData>  $activity
     * @param  list<BindingData>  $bindings
     * @param  list<CronJobData>  $cron_jobs
     * @param  list<AppDeployRunData>  $deploy_history
     * @param  list<AppDomainData>  $domains
     * @param  list<AppHealthPointData>  $health_history
     * @param  list<AppReadinessStepData>|null  $readiness
     * @param  list<DeployData>  $recent_deploys
     */
    public function __construct(
        public array $activity,
        public bool $activity_available,
        public ?string $asleep_since,
        public array $bindings,
        public bool $can_update,
        public array $cron_jobs,
        public array $deploy_history,
        public ?AppDeployStatsData $deploy_stats,
        public array $domains,
        public ?StatusData $health,
        public array $health_history,
        public ?string $health_reason,
        public ?DeployData $live_deploy,
        public string $location_id,
        public ?string $location_name,
        public Monitoring $monitoring,
        public ?AppNextCronData $next_cron,
        public ?array $readiness,
        public array $recent_deploys,
        public ?AppServingData $serving,
        public ?AppOverviewStateData $state,
        public bool $waiting_for_code,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            activity: array_map(static fn (mixed $value): AppActivityData => AppActivityData::fromArray(self::objectValue($value)), self::listValue($data['activity'])),
            activity_available: (bool) $data['activity_available'],
            asleep_since: $data['asleep_since'] === null ? null : (string) $data['asleep_since'],
            bindings: array_map(static fn (mixed $value): BindingData => BindingData::fromArray(self::objectValue($value)), self::listValue($data['bindings'])),
            can_update: (bool) $data['can_update'],
            cron_jobs: array_map(static fn (mixed $value): CronJobData => CronJobData::fromArray(self::objectValue($value)), self::listValue($data['cron_jobs'])),
            deploy_history: array_map(static fn (mixed $value): AppDeployRunData => AppDeployRunData::fromArray(self::objectValue($value)), self::listValue($data['deploy_history'])),
            deploy_stats: $data['deploy_stats'] === null ? null : AppDeployStatsData::fromArray(self::objectValue($data['deploy_stats'])),
            domains: array_map(static fn (mixed $value): AppDomainData => AppDomainData::fromArray(self::objectValue($value)), self::listValue($data['domains'])),
            health: $data['health'] === null ? null : StatusData::fromArray(self::objectValue($data['health'])),
            health_history: array_map(static fn (mixed $value): AppHealthPointData => AppHealthPointData::fromArray(self::objectValue($value)), self::listValue($data['health_history'])),
            health_reason: $data['health_reason'] === null ? null : (string) $data['health_reason'],
            live_deploy: $data['live_deploy'] === null ? null : DeployData::fromArray(self::objectValue($data['live_deploy'])),
            location_id: (string) $data['location_id'],
            location_name: $data['location_name'] === null ? null : (string) $data['location_name'],
            monitoring: Monitoring::fromArray(self::objectValue($data['monitoring'])),
            next_cron: $data['next_cron'] === null ? null : AppNextCronData::fromArray(self::objectValue($data['next_cron'])),
            readiness: $data['readiness'] === null ? null : array_map(static fn (mixed $value): AppReadinessStepData => AppReadinessStepData::fromArray(self::objectValue($value)), self::listValue($data['readiness'])),
            recent_deploys: array_map(static fn (mixed $value): DeployData => DeployData::fromArray(self::objectValue($value)), self::listValue($data['recent_deploys'])),
            serving: $data['serving'] === null ? null : AppServingData::fromArray(self::objectValue($data['serving'])),
            state: $data['state'] === null ? null : AppOverviewStateData::fromArray(self::objectValue($data['state'])),
            waiting_for_code: (bool) $data['waiting_for_code'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['activity'] = array_map(static fn (AppActivityData $value) => $value->toArray(), $this->activity);
        $data['activity_available'] = $this->activity_available;
        $data['asleep_since'] = $this->asleep_since === null ? null : $this->asleep_since;
        $data['bindings'] = array_map(static fn (BindingData $value) => $value->toArray(), $this->bindings);
        $data['can_update'] = $this->can_update;
        $data['cron_jobs'] = array_map(static fn (CronJobData $value) => $value->toArray(), $this->cron_jobs);
        $data['deploy_history'] = array_map(static fn (AppDeployRunData $value) => $value->toArray(), $this->deploy_history);
        $data['deploy_stats'] = $this->deploy_stats === null ? null : $this->deploy_stats->toArray();
        $data['domains'] = array_map(static fn (AppDomainData $value) => $value->toArray(), $this->domains);
        $data['health'] = $this->health === null ? null : $this->health->toArray();
        $data['health_history'] = array_map(static fn (AppHealthPointData $value) => $value->toArray(), $this->health_history);
        $data['health_reason'] = $this->health_reason === null ? null : $this->health_reason;
        $data['live_deploy'] = $this->live_deploy === null ? null : $this->live_deploy->toArray();
        $data['location_id'] = $this->location_id;
        $data['location_name'] = $this->location_name === null ? null : $this->location_name;
        $data['monitoring'] = $this->monitoring->toArray();
        $data['next_cron'] = $this->next_cron === null ? null : $this->next_cron->toArray();
        $data['readiness'] = $this->readiness === null ? null : array_map(static fn (AppReadinessStepData $value) => $value->toArray(), $this->readiness);
        $data['recent_deploys'] = array_map(static fn (DeployData $value) => $value->toArray(), $this->recent_deploys);
        $data['serving'] = $this->serving === null ? null : $this->serving->toArray();
        $data['state'] = $this->state === null ? null : $this->state->toArray();
        $data['waiting_for_code'] = $this->waiting_for_code;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
