<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleConditionData
{
    /**
     * @param  mixed  $value  unsupported OpenAPI anyOf union
     */
    public function __construct(
        public string $field,
        public ?string $key,
        public bool $lower,
        public bool $negate,
        public string $op,
        public mixed $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            field: (string) $data['field'],
            key: $data['key'] === null ? null : (string) $data['key'],
            lower: (bool) $data['lower'],
            negate: (bool) $data['negate'],
            op: (string) $data['op'],
            value: $data['value'] === null ? null : $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['field'] = $this->field;
        $data['key'] = $this->key === null ? null : $this->key;
        $data['lower'] = $this->lower;
        $data['negate'] = $this->negate;
        $data['op'] = $this->op;
        $data['value'] = $this->value === null ? null : $this->value;

        return $data;
    }
}
