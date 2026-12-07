<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class StoreSiteDeploymentData
{
    /**
     * @param  list<SiteContentFileData>  $files
     * @param  array<string, mixed>|null  $source
     */
    public function __construct(
        public bool $activate,
        public array $files,
        public ?array $source,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            activate: (bool) $data['activate'],
            files: array_map(static fn (mixed $value): SiteContentFileData => SiteContentFileData::fromArray(self::objectValue($value)), self::listValue($data['files'])),
            source: $data['source'] === null ? null : self::objectValue($data['source']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['activate'] = $this->activate;
        $data['files'] = array_map(static fn (SiteContentFileData $value) => $value->toArray(), $this->files);
        $data['source'] = $this->source === null ? null : $this->source;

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
