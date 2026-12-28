<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\MeasurementSource;
use App\Data\Measurement;
use UnexpectedValueException;

final readonly class FixtureMeasurementSource implements MeasurementSource
{
    public function __construct(private string $file) {}

    public function read(): iterable
    {
        if (!is_readable($this->file) || filesize($this->file) > 1024 * 1024) {
            throw new UnexpectedValueException('Missing or oversized fixture.');
        }
        $json = file_get_contents($this->file);
        if ($json === false) {
            throw new UnexpectedValueException('Could not read fixture.');
        }
        $rows = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($rows) || !array_is_list($rows)) {
            throw new UnexpectedValueException('Expected an array of measurements.');
        }

        foreach ($rows as $row) {
            if (!is_array($row) || !is_string($row['external_id'] ?? null)
                || !is_string($row['recorded_at'] ?? null) || !is_int($row['value'] ?? null)) {
                throw new UnexpectedValueException('Invalid fixture record.');
            }
            yield new Measurement($row['external_id'], $row['recorded_at'], $row['value']);
        }
    }
}
