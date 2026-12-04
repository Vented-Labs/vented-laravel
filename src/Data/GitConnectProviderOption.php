<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\GitConnectMode;

final readonly class GitConnectProviderOption
{
    public function __construct(
        public GitConnectMode $connect,
        public string $description,
        public string $icon,
        public string $label,
        public string $provider,
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            connect: GitConnectMode::from((string) $data['connect']),
            description: (string) $data['description'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            provider: (string) $data['provider'],
            url: (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['connect'] = $this->connect->value;
        $data['description'] = $this->description;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['provider'] = $this->provider;
        $data['url'] = $this->url;

        return $data;
    }
}
