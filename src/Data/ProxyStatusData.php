<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ProxyMode;
use Vented\Enums\StatusTone;

final readonly class ProxyStatusData
{
    public function __construct(
        public string $icon,
        public string $label,
        public ProxyMode $mode,
        public bool $toggleable,
        public StatusTone $tone,
        public ?string $unavailable_reason,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            mode: ProxyMode::from((string) $data['mode']),
            toggleable: (bool) $data['toggleable'],
            tone: StatusTone::from((string) $data['tone']),
            unavailable_reason: $data['unavailable_reason'] === null ? null : (string) $data['unavailable_reason'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['mode'] = $this->mode->value;
        $data['toggleable'] = $this->toggleable;
        $data['tone'] = $this->tone->value;
        $data['unavailable_reason'] = $this->unavailable_reason === null ? null : $this->unavailable_reason;

        return $data;
    }
}
