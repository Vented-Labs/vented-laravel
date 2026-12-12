<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppDependencyData
{
    public function __construct(
        public string $app_id,
        public string $app_name,
        public bool $direct,
        public string $ecosystem,
        public ?string $environment_slug,
        public string $id,
        public string $manifest_kind,
        public int $monitored_count,
        public string $name,
        public string $package,
        public int $patched_count,
        public StatusData $status,
        public int $unpatched_count,
        public string $version,
        public int $vulnerabilities_count,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            app_id: (string) $data['app_id'],
            app_name: (string) $data['app_name'],
            direct: (bool) $data['direct'],
            ecosystem: (string) $data['ecosystem'],
            environment_slug: $data['environment_slug'] === null ? null : (string) $data['environment_slug'],
            id: (string) $data['id'],
            manifest_kind: (string) $data['manifest_kind'],
            monitored_count: (int) $data['monitored_count'],
            name: (string) $data['name'],
            package: (string) $data['package'],
            patched_count: (int) $data['patched_count'],
            status: StatusData::fromArray(self::objectValue($data['status'])),
            unpatched_count: (int) $data['unpatched_count'],
            version: (string) $data['version'],
            vulnerabilities_count: (int) $data['vulnerabilities_count'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['app_id'] = $this->app_id;
        $data['app_name'] = $this->app_name;
        $data['direct'] = $this->direct;
        $data['ecosystem'] = $this->ecosystem;
        $data['environment_slug'] = $this->environment_slug === null ? null : $this->environment_slug;
        $data['id'] = $this->id;
        $data['manifest_kind'] = $this->manifest_kind;
        $data['monitored_count'] = $this->monitored_count;
        $data['name'] = $this->name;
        $data['package'] = $this->package;
        $data['patched_count'] = $this->patched_count;
        $data['status'] = $this->status->toArray();
        $data['unpatched_count'] = $this->unpatched_count;
        $data['version'] = $this->version;
        $data['vulnerabilities_count'] = $this->vulnerabilities_count;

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
}
