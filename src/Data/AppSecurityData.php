<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppSecurityData
{
    /**
     * @param  list<MalwareFindingData>  $findings
     */
    public function __construct(
        public string $environment_slug,
        public array $findings,
        public string $id,
        public ?string $last_full_scan_at,
        public PhpProtectionSummaryData $php_protection,
        public string $project_id,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            environment_slug: (string) $data['environment_slug'],
            findings: array_map(static fn (mixed $value): MalwareFindingData => MalwareFindingData::fromArray(self::objectValue($value)), self::listValue($data['findings'])),
            id: (string) $data['id'],
            last_full_scan_at: $data['last_full_scan_at'] === null ? null : (string) $data['last_full_scan_at'],
            php_protection: PhpProtectionSummaryData::fromArray(self::objectValue($data['php_protection'])),
            project_id: (string) $data['project_id'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['environment_slug'] = $this->environment_slug;
        $data['findings'] = array_map(static fn (MalwareFindingData $value) => $value->toArray(), $this->findings);
        $data['id'] = $this->id;
        $data['last_full_scan_at'] = $this->last_full_scan_at === null ? null : $this->last_full_scan_at;
        $data['php_protection'] = $this->php_protection->toArray();
        $data['project_id'] = $this->project_id;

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
