<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class RestoreServiceData
{
    public function __construct(
        public string $backup_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            backup_id: (string) $data['backup_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['backup_id'] = $this->backup_id;

        return $data;
    }
}
