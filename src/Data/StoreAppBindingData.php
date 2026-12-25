<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\BindableType;
use Vented\Enums\PortType;
use Vented\Enums\TlsMode;
use Vented\OptionalValue;

final readonly class StoreAppBindingData
{
    public function __construct(
        public ?bool $add_router,
        public string $bindable_id,
        public BindableType $bindable_type,
        public ?string $certificate_id,
        public bool $confirm_replace_existing_records,
        public string $environment_id,
        public string $hostname,
        public ?int $port,
        public PortType $port_type,
        public TlsMode $tls_mode,
        public string|null|OptionalValue $confirmed_records = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            add_router: $data['add_router'] === null ? null : (bool) $data['add_router'],
            bindable_id: (string) $data['bindable_id'],
            bindable_type: BindableType::from((string) $data['bindable_type']),
            certificate_id: $data['certificate_id'] === null ? null : (string) $data['certificate_id'],
            confirm_replace_existing_records: (bool) $data['confirm_replace_existing_records'],
            environment_id: (string) $data['environment_id'],
            hostname: (string) $data['hostname'],
            port: $data['port'] === null ? null : (int) $data['port'],
            port_type: PortType::from((string) $data['port_type']),
            tls_mode: TlsMode::from((string) $data['tls_mode']),
            confirmed_records: array_key_exists('confirmed_records', $data) ? $data['confirmed_records'] === null ? null : (string) $data['confirmed_records'] : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['add_router'] = $this->add_router === null ? null : $this->add_router;
        $data['bindable_id'] = $this->bindable_id;
        $data['bindable_type'] = $this->bindable_type->value;
        $data['certificate_id'] = $this->certificate_id === null ? null : $this->certificate_id;
        $data['confirm_replace_existing_records'] = $this->confirm_replace_existing_records;
        $data['environment_id'] = $this->environment_id;
        $data['hostname'] = $this->hostname;
        $data['port'] = $this->port === null ? null : $this->port;
        $data['port_type'] = $this->port_type->value;
        $data['tls_mode'] = $this->tls_mode->value;
        if ($this->confirmed_records !== OptionalValue::Missing) {
            $data['confirmed_records'] = $this->confirmed_records === null ? null : $this->confirmed_records;
        }

        return $data;
    }
}
