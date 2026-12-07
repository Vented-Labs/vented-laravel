<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StaticSiteShowMeta
{
    public function __construct(
        public bool $can_update,
        public ?SiteDeploymentData $deployment,
        public int $kept_deployments,
        public ServiceLiveData $live,
        public bool $rejected,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
            deployment: $data['deployment'] === null ? null : SiteDeploymentData::fromArray(self::objectValue($data['deployment'])),
            kept_deployments: (int) $data['kept_deployments'],
            live: ServiceLiveData::fromArray(self::objectValue($data['live'])),
            rejected: (bool) $data['rejected'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;
        $data['deployment'] = $this->deployment === null ? null : $this->deployment->toArray();
        $data['kept_deployments'] = $this->kept_deployments;
        $data['live'] = $this->live->toArray();
        $data['rejected'] = $this->rejected;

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
}
