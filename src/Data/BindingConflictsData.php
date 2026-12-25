<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BindingConflictsData
{
    /**
     * @param  list<BindingConflictRecordData>  $records
     */
    public function __construct(
        public string $fingerprint,
        public string $hostname,
        public ?string $provider_label,
        public array $records,
        public bool $will_remove,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fingerprint: (string) $data['fingerprint'],
            hostname: (string) $data['hostname'],
            provider_label: $data['provider_label'] === null ? null : (string) $data['provider_label'],
            records: array_map(static fn (mixed $value): BindingConflictRecordData => BindingConflictRecordData::fromArray(self::objectValue($value)), self::listValue($data['records'])),
            will_remove: (bool) $data['will_remove'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['fingerprint'] = $this->fingerprint;
        $data['hostname'] = $this->hostname;
        $data['provider_label'] = $this->provider_label === null ? null : $this->provider_label;
        $data['records'] = array_map(static fn (BindingConflictRecordData $value) => $value->toArray(), $this->records);
        $data['will_remove'] = $this->will_remove;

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
