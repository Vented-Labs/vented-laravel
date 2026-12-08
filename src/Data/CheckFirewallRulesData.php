<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class CheckFirewallRulesData
{
    public function __construct(
        public ?string $source,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            source: $data['source'] === null ? null : (string) $data['source'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['source'] = $this->source === null ? null : $this->source;

        return $data;
    }
}
