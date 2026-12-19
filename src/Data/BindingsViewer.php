<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\BindableType;
use Vented\Enums\CredentialsScope;

final readonly class BindingsViewer
{
    public function __construct(
        public bool $bucket,
        public ?CredentialsScope $credentials_scope,
        public bool $email,
        public ?string $icon,
        public string $id,
        public string $name,
        public bool $ready,
        public string $subtitle,
        public BindableType $type,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            bucket: (bool) $data['bucket'],
            credentials_scope: $data['credentials_scope'] === null ? null : CredentialsScope::from((string) $data['credentials_scope']),
            email: (bool) $data['email'],
            icon: $data['icon'] === null ? null : (string) $data['icon'],
            id: (string) $data['id'],
            name: (string) $data['name'],
            ready: (bool) $data['ready'],
            subtitle: (string) $data['subtitle'],
            type: BindableType::from((string) $data['type']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['bucket'] = $this->bucket;
        $data['credentials_scope'] = $this->credentials_scope === null ? null : $this->credentials_scope->value;
        $data['email'] = $this->email;
        $data['icon'] = $this->icon === null ? null : $this->icon;
        $data['id'] = $this->id;
        $data['name'] = $this->name;
        $data['ready'] = $this->ready;
        $data['subtitle'] = $this->subtitle;
        $data['type'] = $this->type->value;

        return $data;
    }
}
