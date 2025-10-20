<?php
namespace App\Service\Dashboard;

use App\Dto\Dashboard\JobStatisticsDto;
use App\Repository\Maintenance\JobRepository;

class JobStatisticsService
{
    public function __construct(
        private JobRepository $jobRepository,
    ) {}
    
    public function getJobStatistics(): JobStatisticsDto
    {
        $completedJobs = $this->jobRepository->getCompletedJobs();
        $cancelledJobs = $this->jobRepository->getCancelledJobs();
        $activeJobs = $this->jobRepository->getActiveJobs();

        return new JobStatisticsDto(
            $completedJobs,
            $cancelledJobs,
            $activeJobs
        );
    }
}
