<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class BuildLogLineData
{
    public function __construct(
        public string $id,
        public string $line,
        public string $occurred_at,
        public int $position,
        public string $step,
        public string $stream,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            line: (string) $data['line'],
            occurred_at: (string) $data['occurred_at'],
            position: (int) $data['position'],
            step: (string) $data['step'],
            stream: (string) $data['stream'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['line'] = $this->line;
        $data['occurred_at'] = $this->occurred_at;
        $data['position'] = $this->position;
        $data['step'] = $this->step;
        $data['stream'] = $this->stream;

        return $data;
    }
}
