<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FirewallRuleProblemData
{
    public function __construct(
        public ?int $column,
        public int $line,
        public string $message,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            column: $data['column'] === null ? null : (int) $data['column'],
            line: (int) $data['line'],
            message: (string) $data['message'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['column'] = $this->column === null ? null : $this->column;
        $data['line'] = $this->line;
        $data['message'] = $this->message;

        return $data;
    }
}
