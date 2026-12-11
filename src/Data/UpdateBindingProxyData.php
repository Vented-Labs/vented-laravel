<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ProxyMode;

final readonly class UpdateBindingProxyData
{
    public function __construct(
        public ProxyMode $proxy_mode,
        public bool $switch_to_auto_tls,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            proxy_mode: ProxyMode::from((string) $data['proxy_mode']),
            switch_to_auto_tls: (bool) $data['switch_to_auto_tls'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['proxy_mode'] = $this->proxy_mode->value;
        $data['switch_to_auto_tls'] = $this->switch_to_auto_tls;

        return $data;
    }
}
