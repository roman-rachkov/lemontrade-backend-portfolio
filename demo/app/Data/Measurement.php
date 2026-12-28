<?php

declare(strict_types=1);

namespace App\Data;

use InvalidArgumentException;

final readonly class Measurement
{
    public function __construct(
        public string $externalId,
        public string $recordedAt,
        public int $value,
    ) {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $recordedAt);
        if (!preg_match('/\A[a-z0-9-]{1,48}\z/D', $externalId)
            || $date === false || $date->format('Y-m-d') !== $recordedAt
            || $value < 0 || $value > 1_000_000) {
            throw new InvalidArgumentException('Invalid fixture measurement.');
        }
    }

    /** @return array{external_id: string, recorded_at: string, value: int} */
    public function toRow(): array
    {
        return ['external_id' => $this->externalId, 'recorded_at' => $this->recordedAt, 'value' => $this->value];
    }
}
