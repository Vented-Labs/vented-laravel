<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class FileDirectUploadMeta
{
    /**
     * @param  array<string, mixed>  $part_urls
     */
    public function __construct(
        public string $expires_at,
        public int $expires_in,
        public string $mode,
        public array $part_urls,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            expires_at: (string) $data['expires_at'],
            expires_in: (int) $data['expires_in'],
            mode: (string) $data['mode'],
            part_urls: self::objectValue($data['part_urls']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['expires_at'] = $this->expires_at;
        $data['expires_in'] = $this->expires_in;
        $data['mode'] = $this->mode;
        $data['part_urls'] = $this->part_urls;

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
