<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRulesetShowMeta
{
    /**
     * @param  list<FormOption>  $categories
     * @param  list<FirewallRuleMatchData>  $matches
     * @param  list<FirewallRefOption>  $refs
     */
    public function __construct(
        public bool $can_update,
        public array $categories,
        public array $matches,
        public array $refs,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
            categories: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['categories'])),
            matches: array_map(static fn (mixed $value): FirewallRuleMatchData => FirewallRuleMatchData::fromArray(self::objectValue($value)), self::listValue($data['matches'])),
            refs: array_map(static fn (mixed $value): FirewallRefOption => FirewallRefOption::fromArray(self::objectValue($value)), self::listValue($data['refs'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;
        $data['categories'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->categories);
        $data['matches'] = array_map(static fn (FirewallRuleMatchData $value) => $value->toArray(), $this->matches);
        $data['refs'] = array_map(static fn (FirewallRefOption $value) => $value->toArray(), $this->refs);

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
