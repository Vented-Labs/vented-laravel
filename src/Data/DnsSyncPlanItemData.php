<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class DnsSyncPlanItemData
{
    /**
     * @param  list<BindingConflictRecordData>  $replaces
     */
    public function __construct(
        public string $action,
        public ?string $existing_type,
        public ?string $existing_value,
        public string $name,
        public ?string $reason,
        public array $replaces,
        public string $source,
        public string $type,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: (string) $data['action'],
            existing_type: $data['existing_type'] === null ? null : (string) $data['existing_type'],
            existing_value: $data['existing_value'] === null ? null : (string) $data['existing_value'],
            name: (string) $data['name'],
            reason: $data['reason'] === null ? null : (string) $data['reason'],
            replaces: array_map(static fn (mixed $value): BindingConflictRecordData => BindingConflictRecordData::fromArray(self::objectValue($value)), self::listValue($data['replaces'])),
            source: (string) $data['source'],
            type: (string) $data['type'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['action'] = $this->action;
        $data['existing_type'] = $this->existing_type === null ? null : $this->existing_type;
        $data['existing_value'] = $this->existing_value === null ? null : $this->existing_value;
        $data['name'] = $this->name;
        $data['reason'] = $this->reason === null ? null : $this->reason;
        $data['replaces'] = array_map(static fn (BindingConflictRecordData $value) => $value->toArray(), $this->replaces);
        $data['source'] = $this->source;
        $data['type'] = $this->type;
        $data['value'] = $this->value;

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
