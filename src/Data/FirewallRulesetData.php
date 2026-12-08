<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class FirewallRulesetData
{
    /**
     * @param  list<FirewallRulesetUseData>  $used_by
     */
    public function __construct(
        public ?string $description,
        public string $id,
        public string $name,
        public string $project_id,
        public int $rule_count,
        public string $updated_at,
        public array $used_by,
        public bool $used_by_default,
        public int|null|OptionalValue $matches = OptionalValue::Missing,
        public string|OptionalValue $source = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: $data['description'] === null ? null : (string) $data['description'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            project_id: (string) $data['project_id'],
            rule_count: (int) $data['rule_count'],
            updated_at: (string) $data['updated_at'],
            used_by: array_map(static fn (mixed $value): FirewallRulesetUseData => FirewallRulesetUseData::fromArray(self::objectValue($value)), self::listValue($data['used_by'])),
            used_by_default: (bool) $data['used_by_default'],
            matches: array_key_exists('matches', $data) ? $data['matches'] === null ? null : (int) $data['matches'] : OptionalValue::Missing,
            source: array_key_exists('source', $data) ? (string) $data['source'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['description'] = $this->description === null ? null : $this->description;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['project_id'] = $this->project_id;
        $data['rule_count'] = $this->rule_count;
        $data['updated_at'] = $this->updated_at;
        $data['used_by'] = array_map(static fn (FirewallRulesetUseData $value) => $value->toArray(), $this->used_by);
        $data['used_by_default'] = $this->used_by_default;
        if ($this->matches !== OptionalValue::Missing) {
            $data['matches'] = $this->matches === null ? null : $this->matches;
        }
        if ($this->source !== OptionalValue::Missing) {
            $data['source'] = $this->source;
        }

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
