<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppConfigurationMeta
{
    /**
     * @param  list<string>  $configured_secrets
     * @param  array<string, mixed>  $current_configuration
     * @param  array<string, mixed>  $option_providers
     * @param  list<array<string, mixed>>|null  $origins
     * @param  array<string, mixed>  $secret_updated_at
     */
    public function __construct(
        public bool $can_add_worker,
        public array $configured_secrets,
        public array $current_configuration,
        public ?FirewallCardData $firewall,
        public AppConfigurationMetaFormOptions $form_options,
        public array $option_providers,
        public ?array $origins,
        public array $secret_updated_at,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            can_add_worker: (bool) $data['can_add_worker'],
            configured_secrets: array_map(static fn (mixed $value): string => (string) $value, self::listValue($data['configured_secrets'])),
            current_configuration: self::objectValue($data['current_configuration']),
            firewall: $data['firewall'] === null ? null : FirewallCardData::fromArray(self::objectValue($data['firewall'])),
            form_options: AppConfigurationMetaFormOptions::fromArray(self::objectValue($data['form_options'])),
            option_providers: self::objectValue($data['option_providers']),
            origins: $data['origins'] === null ? null : array_map(static fn (mixed $value): array => self::objectValue($value), self::listValue($data['origins'])),
            secret_updated_at: self::objectValue($data['secret_updated_at']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['can_add_worker'] = $this->can_add_worker;
        $data['configured_secrets'] = $this->configured_secrets;
        $data['current_configuration'] = $this->current_configuration;
        $data['firewall'] = $this->firewall === null ? null : $this->firewall->toArray();
        $data['form_options'] = $this->form_options->toArray();
        $data['option_providers'] = $this->option_providers;
        $data['origins'] = $this->origins === null ? null : $this->origins;
        $data['secret_updated_at'] = $this->secret_updated_at;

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
