<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class GitSyncShowMeta
{
    /**
     * @param  array<string, mixed>  $requirements
     */
    public function __construct(
        public BuildConfigData $build_config,
        public array $requirements,
        public ?string $write_access_url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            build_config: BuildConfigData::fromArray(self::objectValue($data['build_config'])),
            requirements: self::objectValue($data['requirements']),
            write_access_url: $data['write_access_url'] === null ? null : (string) $data['write_access_url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['build_config'] = $this->build_config->toArray();
        $data['requirements'] = $this->requirements;
        $data['write_access_url'] = $this->write_access_url === null ? null : $this->write_access_url;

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
