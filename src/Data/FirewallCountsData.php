<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallCountsData
{
    /**
     * @param  list<FirewallCategoryCountData>  $categories
     * @param  list<FirewallRuleCountData>  $rules
     */
    public function __construct(
        public int $blocked,
        public array $categories,
        public int $ip_blocked,
        public array $rules,
        public int $would_block,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            blocked: (int) $data['blocked'],
            categories: array_map(static fn (mixed $value): FirewallCategoryCountData => FirewallCategoryCountData::fromArray(self::objectValue($value)), self::listValue($data['categories'])),
            ip_blocked: (int) $data['ip_blocked'],
            rules: array_map(static fn (mixed $value): FirewallRuleCountData => FirewallRuleCountData::fromArray(self::objectValue($value)), self::listValue($data['rules'])),
            would_block: (int) $data['would_block'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['blocked'] = $this->blocked;
        $data['categories'] = array_map(static fn (FirewallCategoryCountData $value) => $value->toArray(), $this->categories);
        $data['ip_blocked'] = $this->ip_blocked;
        $data['rules'] = array_map(static fn (FirewallRuleCountData $value) => $value->toArray(), $this->rules);
        $data['would_block'] = $this->would_block;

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
