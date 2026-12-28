<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Data\Measurement;

interface MeasurementSource
{
    /** @return iterable<Measurement> */
    public function read(): iterable;
}
