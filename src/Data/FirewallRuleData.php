<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleData
{
    /**
     * @param  list<string>  $categories
     * @param  list<string>  $refs
     * @param  list<list<FirewallRuleConditionData>>  $when
     */
    public function __construct(
        public string $action,
        public array $categories,
        public int $line,
        public array $refs,
        public string $text,
        public array $when,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: (string) $data['action'],
            categories: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['categories'])),
            line: (int) $data['line'],
            refs: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['refs'])),
            text: (string) $data['text'],
            when: array_map(static fn (mixed $value): array => array_map(static fn (mixed $value): FirewallRuleConditionData => FirewallRuleConditionData::fromArray(self::objectValue($value)), self::listValue($value)), self::listValue($data['when'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['action'] = $this->action;
        $data['categories'] = $this->categories;
        $data['line'] = $this->line;
        $data['refs'] = $this->refs;
        $data['text'] = $this->text;
        $data['when'] = array_map(static fn (array $value) => array_map(static fn (FirewallRuleConditionData $value) => $value->toArray(), $value), $this->when);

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
