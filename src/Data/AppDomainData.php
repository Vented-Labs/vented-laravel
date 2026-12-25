<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\TlsMode;

final readonly class AppDomainData
{
    /**
     * @param  list<AppDomainRecordData>  $dns_records
     */
    public function __construct(
        public ?string $alias_of,
        public bool $dns_managed,
        public array $dns_records,
        public ?string $dns_target,
        public string $hostname,
        public string $id,
        public ?bool $reachable,
        public bool $routed,
        public BindingTlsData $tls,
        public TlsMode $tls_mode,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            alias_of: $data['alias_of'] === null ? null : (string) $data['alias_of'],
            dns_managed: (bool) $data['dns_managed'],
            dns_records: array_map(static fn (mixed $value): AppDomainRecordData => AppDomainRecordData::fromArray(self::objectValue($value)), self::listValue($data['dns_records'])),
            dns_target: $data['dns_target'] === null ? null : (string) $data['dns_target'],
            hostname: (string) $data['hostname'],
            id: (string) $data['id'],
            reachable: $data['reachable'] === null ? null : (bool) $data['reachable'],
            routed: (bool) $data['routed'],
            tls: BindingTlsData::fromArray(self::objectValue($data['tls'])),
            tls_mode: TlsMode::from((string) $data['tls_mode']),
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['alias_of'] = $this->alias_of === null ? null : $this->alias_of;
        $data['dns_managed'] = $this->dns_managed;
        $data['dns_records'] = array_map(static fn (AppDomainRecordData $value) => $value->toArray(), $this->dns_records);
        $data['dns_target'] = $this->dns_target === null ? null : $this->dns_target;
        $data['hostname'] = $this->hostname;
        $data['id'] = $this->id;
        $data['reachable'] = $this->reachable === null ? null : $this->reachable;
        $data['routed'] = $this->routed;
        $data['tls'] = $this->tls->toArray();
        $data['tls_mode'] = $this->tls_mode->value;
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
