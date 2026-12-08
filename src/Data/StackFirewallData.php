<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StackFirewallData
{
    /**
     * @param  list<FirewallRulesetUseData>  $apps
     * @param  list<string>  $off
     */
    public function __construct(
        public array $apps,
        public array $off,
        public FormOption $ruleset,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            apps: array_map(static fn (mixed $value): FirewallRulesetUseData => FirewallRulesetUseData::fromArray(self::objectValue($value)), self::listValue($data['apps'])),
            off: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['off'])),
            ruleset: FormOption::fromArray(self::objectValue($data['ruleset'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['apps'] = array_map(static fn (FirewallRulesetUseData $value) => $value->toArray(), $this->apps);
        $data['off'] = $this->off;
        $data['ruleset'] = $this->ruleset->toArray();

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
