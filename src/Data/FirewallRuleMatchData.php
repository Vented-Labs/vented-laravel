<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleMatchData
{
    public function __construct(
        public ?int $count,
        public string $text,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            count: $data['count'] === null ? null : (int) $data['count'],
            text: (string) $data['text'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['count'] = $this->count === null ? null : $this->count;
        $data['text'] = $this->text;

        return $data;
    }
}
