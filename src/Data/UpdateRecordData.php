<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsRecordType;
use Vented\OptionalValue;

final readonly class UpdateRecordData
{
    public function __construct(
        public string|OptionalValue $name = OptionalValue::Missing,
        public int|null|OptionalValue $priority = OptionalValue::Missing,
        public string|null|OptionalValue $status = OptionalValue::Missing,
        public int|null|OptionalValue $ttl = OptionalValue::Missing,
        public DnsRecordType|OptionalValue $type = OptionalValue::Missing,
        public string|OptionalValue $value = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: array_key_exists('name', $data) ? (string) $data['name'] : OptionalValue::Missing,
            priority: array_key_exists('priority', $data) ? $data['priority'] === null ? null : (int) $data['priority'] : OptionalValue::Missing,
            status: array_key_exists('status', $data) ? $data['status'] === null ? null : (string) $data['status'] : OptionalValue::Missing,
            ttl: array_key_exists('ttl', $data) ? $data['ttl'] === null ? null : (int) $data['ttl'] : OptionalValue::Missing,
            type: array_key_exists('type', $data) ? DnsRecordType::from((string) $data['type']) : OptionalValue::Missing,
            value: array_key_exists('value', $data) ? (string) $data['value'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->name !== OptionalValue::Missing) {
            $data['name'] = $this->name;
        }
        if ($this->priority !== OptionalValue::Missing) {
            $data['priority'] = $this->priority === null ? null : $this->priority;
        }
        if ($this->status !== OptionalValue::Missing) {
            $data['status'] = $this->status === null ? null : $this->status;
        }
        if ($this->ttl !== OptionalValue::Missing) {
            $data['ttl'] = $this->ttl === null ? null : $this->ttl;
        }
        if ($this->type !== OptionalValue::Missing) {
            $data['type'] = $this->type->value;
        }
        if ($this->value !== OptionalValue::Missing) {
            $data['value'] = $this->value;
        }

        return $data;
    }
}
