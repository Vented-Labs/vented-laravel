<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AccessTargetType;

final readonly class AccessTargetData
{
    /**
     * @param  list<string>  $hostnames
     */
    public function __construct(
        public bool $edge_routed,
        public ?string $edge_unavailable_reason,
        public array $hostnames,
        public string $id,
        public string $name,
        public ?AccessPolicyData $policy,
        public int $sign_ins,
        public StatusData $status,
        public bool $supported,
        public AccessTargetType $type,
        public ?string $unsupported_reason,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            edge_routed: (bool) $data['edge_routed'],
            edge_unavailable_reason: $data['edge_unavailable_reason'] === null ? null : (string) $data['edge_unavailable_reason'],
            hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['hostnames'])),
            id: (string) $data['id'],
            name: (string) $data['name'],
            policy: $data['policy'] === null ? null : AccessPolicyData::fromArray(self::objectValue($data['policy'])),
            sign_ins: (int) $data['sign_ins'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            supported: (bool) $data['supported'],
            type: AccessTargetType::from((string) $data['type']),
            unsupported_reason: $data['unsupported_reason'] === null ? null : (string) $data['unsupported_reason'],
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['edge_routed'] = $this->edge_routed;
        $data['edge_unavailable_reason'] = $this->edge_unavailable_reason === null ? null : $this->edge_unavailable_reason;
        $data['hostnames'] = $this->hostnames;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['policy'] = $this->policy === null ? null : $this->policy->toArray();
        $data['sign_ins'] = $this->sign_ins;
        $data['status'] = $this->status->toArray();
        $data['supported'] = $this->supported;
        $data['type'] = $this->type->value;
        $data['unsupported_reason'] = $this->unsupported_reason === null ? null : $this->unsupported_reason;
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
