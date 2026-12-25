<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class SyncZoneDnsRecordsData
{
    public function __construct(
        public string|null|OptionalValue $confirmed_records = OptionalValue::Missing,
        public bool|OptionalValue $include_acme_delegation = OptionalValue::Missing,
        public bool|OptionalValue $include_email = OptionalValue::Missing,
        public string|null|OptionalValue $name = OptionalValue::Missing,
        public bool|OptionalValue $overwrite_conflicts = OptionalValue::Missing,
        public string|null|OptionalValue $type = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            confirmed_records: array_key_exists('confirmed_records', $data) ? $data['confirmed_records'] === null ? null : (string) $data['confirmed_records'] : OptionalValue::Missing,
            include_acme_delegation: array_key_exists('include_acme_delegation', $data) ? (bool) $data['include_acme_delegation'] : OptionalValue::Missing,
            include_email: array_key_exists('include_email', $data) ? (bool) $data['include_email'] : OptionalValue::Missing,
            name: array_key_exists('name', $data) ? $data['name'] === null ? null : (string) $data['name'] : OptionalValue::Missing,
            overwrite_conflicts: array_key_exists('overwrite_conflicts', $data) ? (bool) $data['overwrite_conflicts'] : OptionalValue::Missing,
            type: array_key_exists('type', $data) ? $data['type'] === null ? null : (string) $data['type'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->confirmed_records !== OptionalValue::Missing) {
            $data['confirmed_records'] = $this->confirmed_records === null ? null : $this->confirmed_records;
        }
        if ($this->include_acme_delegation !== OptionalValue::Missing) {
            $data['include_acme_delegation'] = $this->include_acme_delegation;
        }
        if ($this->include_email !== OptionalValue::Missing) {
            $data['include_email'] = $this->include_email;
        }
        if ($this->name !== OptionalValue::Missing) {
            $data['name'] = $this->name === null ? null : $this->name;
        }
        if ($this->overwrite_conflicts !== OptionalValue::Missing) {
            $data['overwrite_conflicts'] = $this->overwrite_conflicts;
        }
        if ($this->type !== OptionalValue::Missing) {
            $data['type'] = $this->type === null ? null : $this->type;
        }

        return $data;
    }
}
