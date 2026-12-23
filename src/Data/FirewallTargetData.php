<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\FirewallTargetType;

final readonly class FirewallTargetData
{
    public function __construct(
        public ?FirewallCountsData $counts,
        public bool $edge_routed,
        public ?string $edge_unavailable_reason,
        public bool $follows_default,
        public string $id,
        public string $name,
        public int $patches_waiting,
        public FirewallPolicyData $policy,
        public bool $ready_to_block,
        public StatusData $status,
        public bool $supports_php_protection,
        public FirewallTargetType $type,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            counts: $data['counts'] === null ? null : FirewallCountsData::fromArray(self::objectValue($data['counts'])),
            edge_routed: (bool) $data['edge_routed'],
            edge_unavailable_reason: $data['edge_unavailable_reason'] === null ? null : (string) $data['edge_unavailable_reason'],
            follows_default: (bool) $data['follows_default'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            patches_waiting: (int) $data['patches_waiting'],
            policy: FirewallPolicyData::fromArray(self::objectValue($data['policy'])),
            ready_to_block: (bool) $data['ready_to_block'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            supports_php_protection: (bool) $data['supports_php_protection'],
            type: FirewallTargetType::from((string) $data['type']),
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['counts'] = $this->counts === null ? null : $this->counts->toArray();
        $data['edge_routed'] = $this->edge_routed;
        $data['edge_unavailable_reason'] = $this->edge_unavailable_reason === null ? null : $this->edge_unavailable_reason;
        $data['follows_default'] = $this->follows_default;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['patches_waiting'] = $this->patches_waiting;
        $data['policy'] = $this->policy->toArray();
        $data['ready_to_block'] = $this->ready_to_block;
        $data['status'] = $this->status->toArray();
        $data['supports_php_protection'] = $this->supports_php_protection;
        $data['type'] = $this->type->value;
        $data['url'] = $this->url;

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
