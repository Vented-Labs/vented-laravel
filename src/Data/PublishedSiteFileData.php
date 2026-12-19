<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PublishedSiteFileData
{
    public function __construct(
        public ?string $content,
        public string $encoding,
        public string $path,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            content: $data['content'] === null ? null : (string) $data['content'],
            encoding: (string) $data['encoding'],
            path: (string) $data['path'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['content'] = $this->content === null ? null : $this->content;
        $data['encoding'] = $this->encoding;
        $data['path'] = $this->path;

        return $data;
    }
}
