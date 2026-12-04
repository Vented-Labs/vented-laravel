<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppTerminalSshHostKey
{
    public function __construct(
        public string $fingerprint,
        public string $public_key,
        public string $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            fingerprint: (string) $data['fingerprint'],
            public_key: (string) $data['public_key'],
            type: (string) $data['type'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['fingerprint'] = $this->fingerprint;
        $data['public_key'] = $this->public_key;
        $data['type'] = $this->type;

        return $data;
    }
}
