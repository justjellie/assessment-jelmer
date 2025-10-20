<?php

namespace App\Factory\Dashboard;

use App\Dto\Dashboard\GlobalStatisticsDto;
use App\Dto\Dashboard\JobStatisticsDto;
use App\Dto\Dashboard\TaskStatisticsDto;
use App\Dto\Dashboard\VehicleStatisticsDto;
use App\Service\Dashboard\JobStatisticsService;
use App\Service\Dashboard\TaskStatisticsService;
use App\Service\Dashboard\VehicleStatisticsService;

class DashboardFactory
{
    public function __construct(
        private VehicleStatisticsService $vehicleStatisticsService,
        private TaskStatisticsService $taskStatisticsService,
        private JobStatisticsService $jobStatisticsService
    ) {
    }

    public function getGlobalStatistics(): GlobalStatisticsDto {
        return new GlobalStatisticsDto(
            $this->getVehicleStatistics(),
            $this->getTaskStatistics(),
            $this->getJobStatistics(),
        );
    }

    private function getVehicleStatistics(): VehicleStatisticsDto
    {
        return $this->vehicleStatisticsService->getVehicleStatistics();
    }

    private function getJobStatistics(): JobStatisticsDto {
        return $this->jobStatisticsService->getJobStatistics();
    }

    private function getTaskStatistics(): TaskStatisticsDto {
        return $this->taskStatisticsService->getTaskStatistics();
    }
}