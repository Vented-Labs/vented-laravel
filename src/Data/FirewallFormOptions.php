<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallFormOptions
{
    /**
     * @param  list<FormOption>  $categories
     * @param  list<FormOption>  $custom_rulesets
     * @param  list<FormOption>  $levels
     * @param  list<FormOption>  $modes
     * @param  list<FormOption>  $rulesets
     */
    public function __construct(
        public array $categories,
        public array $custom_rulesets,
        public array $levels,
        public array $modes,
        public array $rulesets,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            categories: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['categories'])),
            custom_rulesets: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['custom_rulesets'])),
            levels: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['levels'])),
            modes: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['modes'])),
            rulesets: array_map(static fn (mixed $value): FormOption => FormOption::fromArray(self::objectValue($value)), self::listValue($data['rulesets'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['categories'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->categories);
        $data['custom_rulesets'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->custom_rulesets);
        $data['levels'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->levels);
        $data['modes'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->modes);
        $data['rulesets'] = array_map(static fn (FormOption $value) => $value->toArray(), $this->rulesets);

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
