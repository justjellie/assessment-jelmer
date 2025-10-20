<?php

namespace App\Dto\Dashboard;

class JobStatisticsDto
{
    public function __construct(
        private readonly int $totalCompletedJobs,
        private readonly int $totalCanceledJobs,
        private readonly int $totalActiveJobs
    ) {}

    public function getTotalCompletedJobs(): int
    {
        return $this->totalCompletedJobs;
    }

    public function getTotalCanceledJobs(): int
    {
        return $this->totalCanceledJobs;
    }
    
    public function getTotalActiveJobs(): int
    {
        return $this->totalActiveJobs;
    }
}
