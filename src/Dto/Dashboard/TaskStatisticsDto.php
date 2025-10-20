<?php

namespace App\Dto\Dashboard;

class TaskStatisticsDto
{
    public function __construct(
        private readonly int $avarageIntervalKm,
        private readonly int $avarageIntervalDays,
    ) {}

    public function getAvarageIntervalKm(): int
    {
        return $this->avarageIntervalKm;
    }

    public function getAvarageIntervalDays(): int
    {
        return $this->avarageIntervalDays;
    }
}
