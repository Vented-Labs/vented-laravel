<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class SiteContentUploadData
{
    /**
     * @param  array<string, mixed>  $headers
     */
    public function __construct(
        public int $expires_at,
        public array $headers,
        public string $sha256,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            expires_at: (int) $data['expires_at'],
            headers: self::objectValue($data['headers']),
            sha256: (string) $data['sha256'],
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['expires_at'] = $this->expires_at;
        $data['headers'] = $this->headers;
        $data['sha256'] = $this->sha256;
        $data['url'] = $this->url;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }
}
