<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DomainService;
use Vented\Enums\DomainType;

final readonly class DnsZoneData
{
    /**
     * @param  list<DomainService>  $services
     */
    public function __construct(
        public int $bindings_count,
        public ?DnsZoneBoundTo $bound_to,
        public string $dns_provider_label,
        public string $domain,
        public string $id,
        public int $records_count,
        public array $services,
        public ?StatusData $status,
        public DomainType $type,
        public bool $verified,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bindings_count: (int) $data['bindings_count'],
            bound_to: $data['bound_to'] === null ? null : DnsZoneBoundTo::fromArray(self::objectValue($data['bound_to'])),
            dns_provider_label: (string) $data['dns_provider_label'],
            domain: (string) $data['domain'],
            id: (string) $data['id'],
            records_count: (int) $data['records_count'],
            services: array_map(static fn (mixed $value): DomainService => DomainService::from((string) $value), self::listValue($data['services'])),
            status: $data['status'] === null ? null : StatusData::fromArray(self::objectValue($data['status'])),
            type: DomainType::from((string) $data['type']),
            verified: (bool) $data['verified'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['bindings_count'] = $this->bindings_count;
        $data['bound_to'] = $this->bound_to === null ? null : $this->bound_to->toArray();
        $data['dns_provider_label'] = $this->dns_provider_label;
        $data['domain'] = $this->domain;
        $data['id'] = $this->id;
        $data['records_count'] = $this->records_count;
        $data['services'] = array_map(static fn (DomainService $value) => $value->value, $this->services);
        $data['status'] = $this->status === null ? null : $this->status->toArray();
        $data['type'] = $this->type->value;
        $data['verified'] = $this->verified;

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
