<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\OptionalValue;

final readonly class UpdateFirewallRulesetData
{
    public function __construct(
        public string|null|OptionalValue $description = OptionalValue::Missing,
        public string|OptionalValue $name = OptionalValue::Missing,
        public string|null|OptionalValue $source = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            description: array_key_exists('description', $data) ? $data['description'] === null ? null : (string) $data['description'] : OptionalValue::Missing,
            name: array_key_exists('name', $data) ? (string) $data['name'] : OptionalValue::Missing,
            source: array_key_exists('source', $data) ? $data['source'] === null ? null : (string) $data['source'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->description !== OptionalValue::Missing) {
            $data['description'] = $this->description === null ? null : $this->description;
        }
        if ($this->name !== OptionalValue::Missing) {
            $data['name'] = $this->name;
        }
        if ($this->source !== OptionalValue::Missing) {
            $data['source'] = $this->source === null ? null : $this->source;
        }

        return $data;
    }
}
