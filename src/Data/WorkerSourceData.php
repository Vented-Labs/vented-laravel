<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class WorkerSourceData
{
    /**
     * @param  list<StoreAppBlockStorageAttachmentData>  $attachments
     * @param  array<string, mixed>  $bindings
     * @param  array<string, mixed>  $configuration
     * @param  array<string, mixed>  $links
     * @param  array<string, mixed>  $literals
     */
    public function __construct(
        public array $attachments,
        public array $bindings,
        public array $configuration,
        public string $id,
        public array $links,
        public array $literals,
        public string $name,
        public string $runtime,
        public string $version,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            attachments: array_map(static fn (mixed $value): StoreAppBlockStorageAttachmentData => StoreAppBlockStorageAttachmentData::fromArray(self::objectValue($value)), self::listValue($data['attachments'])),
            bindings: self::objectValue($data['bindings']),
            configuration: self::objectValue($data['configuration']),
            id: (string) $data['id'],
            links: self::objectValue($data['links']),
            literals: self::objectValue($data['literals']),
            name: (string) $data['name'],
            runtime: (string) $data['runtime'],
            version: (string) $data['version'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['attachments'] = array_map(static fn (StoreAppBlockStorageAttachmentData $value) => $value->toArray(), $this->attachments);
        $data['bindings'] = $this->bindings;
        $data['configuration'] = $this->configuration;
        $data['id'] = $this->id;
        $data['links'] = $this->links;
        $data['literals'] = $this->literals;
        $data['name'] = $this->name;
        $data['runtime'] = $this->runtime;
        $data['version'] = $this->version;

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
