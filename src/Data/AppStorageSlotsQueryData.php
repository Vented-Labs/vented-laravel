<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\InstallableType;

final readonly class AppStorageSlotsQueryData
{
    public function __construct(
        public string $configuration,
        public string $installable,
        public InstallableType $installable_type,
        public string $version,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            configuration: (string) $data['configuration'],
            installable: (string) $data['installable'],
            installable_type: InstallableType::from((string) $data['installable_type']),
            version: (string) $data['version'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['configuration'] = $this->configuration;
        $data['installable'] = $this->installable;
        $data['installable_type'] = $this->installable_type->value;
        $data['version'] = $this->version;

        return $data;
    }
}
