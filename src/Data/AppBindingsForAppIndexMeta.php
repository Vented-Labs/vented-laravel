<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppBindingsForAppIndexMeta
{
    /**
     * @param  list<PrivateNetworkIngressRouteData>  $private_network_routes
     * @param  list<TelemetryRequestDomain>|null  $requests
     */
    public function __construct(
        public ?AccessDomainsData $access,
        public ?FormOption $current_app,
        public AppBindingsForAppIndexMetaFormOptions $form_options,
        public array $private_network_routes,
        public ?array $requests,
        public ?AppDomainRoutingMeta $routing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            access: $data['access'] === null ? null : AccessDomainsData::fromArray(self::objectValue($data['access'])),
            current_app: $data['current_app'] === null ? null : FormOption::fromArray(self::objectValue($data['current_app'])),
            form_options: AppBindingsForAppIndexMetaFormOptions::fromArray(self::objectValue($data['form_options'])),
            private_network_routes: array_map(static fn (mixed $value): PrivateNetworkIngressRouteData => PrivateNetworkIngressRouteData::fromArray(self::objectValue($value)), self::listValue($data['private_network_routes'])),
            requests: $data['requests'] === null ? null : array_map(static fn (mixed $value): TelemetryRequestDomain => TelemetryRequestDomain::fromArray(self::objectValue($value)), self::listValue($data['requests'])),
            routing: $data['routing'] === null ? null : AppDomainRoutingMeta::fromArray(self::objectValue($data['routing'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['access'] = $this->access === null ? null : $this->access->toArray();
        $data['current_app'] = $this->current_app === null ? null : $this->current_app->toArray();
        $data['form_options'] = $this->form_options->toArray();
        $data['private_network_routes'] = array_map(static fn (PrivateNetworkIngressRouteData $value) => $value->toArray(), $this->private_network_routes);
        $data['requests'] = $this->requests === null ? null : array_map(static fn (TelemetryRequestDomain $value) => $value->toArray(), $this->requests);
        $data['routing'] = $this->routing === null ? null : $this->routing->toArray();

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
