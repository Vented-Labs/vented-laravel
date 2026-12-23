<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class PrivateNetworkProviderOptionData
{
    /**
     * @param  list<string>  $capabilities
     * @param  list<string>  $capability_labels
     * @param  list<string>  $setup_steps
     */
    public function __construct(
        public bool $available,
        public array $capabilities,
        public array $capability_labels,
        public string $console_label,
        public string $console_url,
        public string $credential_help,
        public string $credential_label,
        public string $credential_mode,
        public string $credential_placeholder,
        public string $description,
        public string $endpoint_label,
        public string $exit_node_placeholder,
        public string $icon,
        public string $label,
        public string $network_noun,
        public string $service_host_placeholder,
        public array $setup_steps,
        public string $tag_placeholder,
        public string $value,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            available: (bool) $data['available'],
            capabilities: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['capabilities'])),
            capability_labels: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['capability_labels'])),
            console_label: (string) $data['console_label'],
            console_url: (string) $data['console_url'],
            credential_help: (string) $data['credential_help'],
            credential_label: (string) $data['credential_label'],
            credential_mode: (string) $data['credential_mode'],
            credential_placeholder: (string) $data['credential_placeholder'],
            description: (string) $data['description'],
            endpoint_label: (string) $data['endpoint_label'],
            exit_node_placeholder: (string) $data['exit_node_placeholder'],
            icon: (string) $data['icon'],
            label: (string) $data['label'],
            network_noun: (string) $data['network_noun'],
            service_host_placeholder: (string) $data['service_host_placeholder'],
            setup_steps: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['setup_steps'])),
            tag_placeholder: (string) $data['tag_placeholder'],
            value: (string) $data['value'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['available'] = $this->available;
        $data['capabilities'] = $this->capabilities;
        $data['capability_labels'] = $this->capability_labels;
        $data['console_label'] = $this->console_label;
        $data['console_url'] = $this->console_url;
        $data['credential_help'] = $this->credential_help;
        $data['credential_label'] = $this->credential_label;
        $data['credential_mode'] = $this->credential_mode;
        $data['credential_placeholder'] = $this->credential_placeholder;
        $data['description'] = $this->description;
        $data['endpoint_label'] = $this->endpoint_label;
        $data['exit_node_placeholder'] = $this->exit_node_placeholder;
        $data['icon'] = $this->icon;
        $data['label'] = $this->label;
        $data['network_noun'] = $this->network_noun;
        $data['service_host_placeholder'] = $this->service_host_placeholder;
        $data['setup_steps'] = $this->setup_steps;
        $data['tag_placeholder'] = $this->tag_placeholder;
        $data['value'] = $this->value;

        return $data;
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
