<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AccessDomainsData
{
    /**
     * @param  list<string>  $unprotected_hostnames
     */
    public function __construct(
        public bool $can_update,
        public bool $edge_routed,
        public ?string $edge_unavailable_reason,
        public bool $protected,
        public StatusData $status,
        public bool $supported,
        public array $unprotected_hostnames,
        public ?string $unsupported_reason,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_update: (bool) $data['can_update'],
            edge_routed: (bool) $data['edge_routed'],
            edge_unavailable_reason: $data['edge_unavailable_reason'] === null ? null : (string) $data['edge_unavailable_reason'],
            protected: (bool) $data['protected'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            supported: (bool) $data['supported'],
            unprotected_hostnames: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['unprotected_hostnames'])),
            unsupported_reason: $data['unsupported_reason'] === null ? null : (string) $data['unsupported_reason'],
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_update'] = $this->can_update;
        $data['edge_routed'] = $this->edge_routed;
        $data['edge_unavailable_reason'] = $this->edge_unavailable_reason === null ? null : $this->edge_unavailable_reason;
        $data['protected'] = $this->protected;
        $data['status'] = $this->status->toArray();
        $data['supported'] = $this->supported;
        $data['unprotected_hostnames'] = $this->unprotected_hostnames;
        $data['unsupported_reason'] = $this->unsupported_reason === null ? null : $this->unsupported_reason;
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
