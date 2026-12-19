<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PublishSiteFilesData
{
    /**
     * @param  list<PublishedSiteFileData>  $files
     */
    public function __construct(
        public array $files,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            files: array_map(static fn (mixed $value): PublishedSiteFileData => PublishedSiteFileData::fromArray(self::objectValue($value)), self::listValue($data['files'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['files'] = array_map(static fn (PublishedSiteFileData $value) => $value->toArray(), $this->files);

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

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
