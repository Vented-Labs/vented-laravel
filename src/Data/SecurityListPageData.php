<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SecurityListPageData
{
    public function __construct(
        public int $current_page,
        public ?int $from,
        public int $last_page,
        public int $per_page,
        public ?int $to,
        public int $total,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            current_page: (int) $data['current_page'],
            from: $data['from'] === null ? null : (int) $data['from'],
            last_page: (int) $data['last_page'],
            per_page: (int) $data['per_page'],
            to: $data['to'] === null ? null : (int) $data['to'],
            total: (int) $data['total'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['current_page'] = $this->current_page;
        $data['from'] = $this->from === null ? null : $this->from;
        $data['last_page'] = $this->last_page;
        $data['per_page'] = $this->per_page;
        $data['to'] = $this->to === null ? null : $this->to;
        $data['total'] = $this->total;

        return $data;
    }
}
