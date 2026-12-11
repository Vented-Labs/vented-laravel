<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\AppOverviewAction;

final readonly class AppOverviewActionData
{
    public function __construct(
        public AppOverviewAction $key,
        public string $label,
        public ?string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            key: AppOverviewAction::from((string) $data['key']),
            label: (string) $data['label'],
            url: $data['url'] === null ? null : (string) $data['url'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['key'] = $this->key->value;
        $data['label'] = $this->label;
        $data['url'] = $this->url === null ? null : $this->url;

        return $data;
    }
}
