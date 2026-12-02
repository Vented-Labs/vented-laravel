<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\OnboardingStart;
use Vented\OptionalValue;

final readonly class UpdateOnboardingData
{
    public function __construct(
        public string|OptionalValue $experience = OptionalValue::Missing,
        public string|OptionalValue $goal = OptionalValue::Missing,
        public OnboardingStart|OptionalValue $start = OptionalValue::Missing,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            experience: array_key_exists('experience', $data) ? (string) $data['experience'] : OptionalValue::Missing,
            goal: array_key_exists('goal', $data) ? (string) $data['goal'] : OptionalValue::Missing,
            start: array_key_exists('start', $data) ? OnboardingStart::from((string) $data['start']) : OptionalValue::Missing,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        if ($this->experience !== OptionalValue::Missing) {
            $data['experience'] = $this->experience;
        }
        if ($this->goal !== OptionalValue::Missing) {
            $data['goal'] = $this->goal;
        }
        if ($this->start !== OptionalValue::Missing) {
            $data['start'] = $this->start->value;
        }

        return $data;
    }
}
