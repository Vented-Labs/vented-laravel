<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\DnsConnectMode;
use Vented\Enums\DnsProvider;

final readonly class DnsProviderOption
{
    /**
     * @param  list<string>  $capabilities
     * @param  list<array<string, mixed>>  $permissions
     */
    public function __construct(
        public array $capabilities,
        public DnsConnectMode $connect_mode,
        public string $description,
        public string $icon,
        public string $label,
        public string $link_action_label,
        public string $link_instructions,
        public ?string $oauth_connect_url,
        public array $permissions,
        public string $token_guide_url,
        public string $token_label,
        public bool $token_prefilled,
        public DnsProvider $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            capabilities: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['capabilities'])),
            connect_mode: DnsConnectMode::from((string) $data['connect_mode']),
            description: (string) $data['description'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            link_action_label: (string) $data['link_action_label'],
            link_instructions: (string) $data['link_instructions'],
            oauth_connect_url: $data['oauth_connect_url'] === null ? null : (string) $data['oauth_connect_url'],
            permissions: array_map(static fn (mixed $value): array => self::objectValue($value), self::listValue($data['permissions'])),
            token_guide_url: (string) $data['token_guide_url'],
            token_label: (string) $data['token_label'],
            token_prefilled: (bool) $data['token_prefilled'],
            value: DnsProvider::from((string) $data['value']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['capabilities'] = $this->capabilities;
        $data['connect_mode'] = $this->connect_mode->value;
        $data['description'] = $this->description;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['link_action_label'] = $this->link_action_label;
        $data['link_instructions'] = $this->link_instructions;
        $data['oauth_connect_url'] = $this->oauth_connect_url === null ? null : $this->oauth_connect_url;
        $data['permissions'] = $this->permissions;
        $data['token_guide_url'] = $this->token_guide_url;
        $data['token_label'] = $this->token_label;
        $data['token_prefilled'] = $this->token_prefilled;
        $data['value'] = $this->value->value;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private static function objectValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an object value.');
        }

        /** @var array<string, mixed> $value */
        return $value;
    }

    /**
     * @return list<mixed>
     */
    private static function listValue(mixed $value): array
    {
        if (! is_array($value)) {
            throw new \InvalidArgumentException('Expected an array value.');
        }

        return array_values($value);
    }
}
