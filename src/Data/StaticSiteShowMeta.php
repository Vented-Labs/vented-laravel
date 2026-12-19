<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StaticSiteShowMeta
{
    /**
     * @param  list<string>  $hostnames
     */
    public function __construct(
        public bool $can_update,
        public ?SiteDeploymentData $deployment,
        public array $hostnames,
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
            hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hostnames'])),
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
        $data['hostnames'] = $this->hostnames;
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
