<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppBindingProxyMeta
{
    public function __construct(
        public ?string $warning,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            warning: $data['warning'] === null ? null : (string) $data['warning'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['warning'] = $this->warning === null ? null : $this->warning;

        return $data;
    }
}
