<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PublishedSiteMeta
{
    public function __construct(
        public ?string $site_url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            site_url: $data['site_url'] === null ? null : (string) $data['site_url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['site_url'] = $this->site_url === null ? null : $this->site_url;

        return $data;
    }
}
