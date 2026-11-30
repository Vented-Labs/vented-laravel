<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class RollbackTargetData
{
    public function __construct(
        public NamedOption $build_config,
        public string $build_id,
        public ?string $commit_sha,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            build_config: NamedOption::fromArray(self::objectValue($data['build_config'])),
            build_id: (string) $data['build_id'],
            commit_sha: $data['commit_sha'] === null ? null : (string) $data['commit_sha'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['build_config'] = $this->build_config->toArray();
        $data['build_id'] = $this->build_id;
        $data['commit_sha'] = $this->commit_sha === null ? null : $this->commit_sha;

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
