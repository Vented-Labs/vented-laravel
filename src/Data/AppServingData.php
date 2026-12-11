<?php

declare(strict_types=1);

namespace Vented\Data;

final readonly class AppServingData
{
    public function __construct(
        public ?DeployData $attempt,
        public ?string $attempt_state,
        public ?DeployData $deploy,
        public ?DeployData $last_good_deploy,
        public bool $now,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            attempt: $data['attempt'] === null ? null : DeployData::fromArray(self::objectValue($data['attempt'])),
            attempt_state: $data['attempt_state'] === null ? null : (string) $data['attempt_state'],
            deploy: $data['deploy'] === null ? null : DeployData::fromArray(self::objectValue($data['deploy'])),
            last_good_deploy: $data['last_good_deploy'] === null ? null : DeployData::fromArray(self::objectValue($data['last_good_deploy'])),
            now: (bool) $data['now'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['attempt'] = $this->attempt === null ? null : $this->attempt->toArray();
        $data['attempt_state'] = $this->attempt_state === null ? null : $this->attempt_state;
        $data['deploy'] = $this->deploy === null ? null : $this->deploy->toArray();
        $data['last_good_deploy'] = $this->last_good_deploy === null ? null : $this->last_good_deploy->toArray();
        $data['now'] = $this->now;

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
