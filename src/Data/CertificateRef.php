<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class CertificateRef
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $publicly_trusted,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            name: (string) $data['name'],
            publicly_trusted: (bool) $data['publicly_trusted'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['publicly_trusted'] = $this->publicly_trusted;

        return $data;
    }
}
