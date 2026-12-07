<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SiteContentFileData
{
    public function __construct(
        public string $path,
        public string $sha256,
        public int $size,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            path: (string) $data['path'],
            sha256: (string) $data['sha256'],
            size: (int) $data['size'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['path'] = $this->path;
        $data['sha256'] = $this->sha256;
        $data['size'] = $this->size;

        return $data;
    }
}
