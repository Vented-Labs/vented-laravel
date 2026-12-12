<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AdvisoryAttributionData
{
    public function __construct(
        public string $holder,
        public ?string $license_url,
        public string $notice,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            holder: (string) $data['holder'],
            license_url: $data['license_url'] === null ? null : (string) $data['license_url'],
            notice: (string) $data['notice'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['holder'] = $this->holder;
        $data['license_url'] = $this->license_url === null ? null : $this->license_url;
        $data['notice'] = $this->notice;

        return $data;
    }
}
