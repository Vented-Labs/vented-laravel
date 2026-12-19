<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class RecentSiteDeploymentData
{
    public function __construct(
        public SiteDeploymentData $deployment,
        public NamedOption $site,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            deployment: SiteDeploymentData::fromArray(self::objectValue($data['deployment'])),
            site: NamedOption::fromArray(self::objectValue($data['site'])),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['deployment'] = $this->deployment->toArray();
        $data['site'] = $this->site->toArray();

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
