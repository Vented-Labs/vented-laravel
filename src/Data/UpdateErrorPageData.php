<?php

declare(strict_types=1);

namespace Vented\Data;

use Vented\Enums\ErrorPageMode;

final readonly class UpdateErrorPageData
{
    public function __construct(
        public ?string $accent,
        public ?string $heading,
        public ?string $html,
        public ?string $logo,
        public ?string $message,
        public ErrorPageMode $mode,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            accent: $data['accent'] === null ? null : (string) $data['accent'],
            heading: $data['heading'] === null ? null : (string) $data['heading'],
            html: $data['html'] === null ? null : (string) $data['html'],
            logo: $data['logo'] === null ? null : (string) $data['logo'],
            message: $data['message'] === null ? null : (string) $data['message'],
            mode: ErrorPageMode::from((string) $data['mode']),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];
        $data['accent'] = $this->accent === null ? null : $this->accent;
        $data['heading'] = $this->heading === null ? null : $this->heading;
        $data['html'] = $this->html === null ? null : $this->html;
        $data['logo'] = $this->logo === null ? null : $this->logo;
        $data['message'] = $this->message === null ? null : $this->message;
        $data['mode'] = $this->mode->value;

        return $data;
    }
}
