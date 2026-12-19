<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PlanCatalogGateData
{
    /**
     * @param  array<string, mixed>  $labels
     * @param  list<string>  $plans
     */
    public function __construct(
        public string $label,
        public array $labels,
        public array $plans,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            label: (string) $data['label'],
            labels: self::objectValue($data['labels']),
            plans: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['plans'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['label'] = $this->label;
        $data['labels'] = $this->labels;
        $data['plans'] = $this->plans;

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
