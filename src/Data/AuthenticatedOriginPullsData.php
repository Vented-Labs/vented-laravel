<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AuthenticatedOriginPullsData
{
    public function __construct(
        public bool $enabled,
        public int $enforced_hostnames_count,
        public bool $opted_out,
        public bool $supported,
        public ?string $unavailable_reason,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            enabled: (bool) $data['enabled'],
            enforced_hostnames_count: (int) $data['enforced_hostnames_count'],
            opted_out: (bool) $data['opted_out'],
            supported: (bool) $data['supported'],
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['enabled'] = $this->enabled;
        $data['enforced_hostnames_count'] = $this->enforced_hostnames_count;
        $data['opted_out'] = $this->opted_out;
        $data['supported'] = $this->supported;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;

        return $data;
    }
}
