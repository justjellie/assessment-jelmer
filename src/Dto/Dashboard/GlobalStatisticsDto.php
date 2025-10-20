<?php

namespace App\Dto\Dashboard;

class GlobalStatisticsDto
{
    public function __construct(
        private VehicleStatisticsDto $vehicleStatisticsDto,
        private TaskStatisticsDto $taskStatisticsDto,
        private JobStatisticsDto $jobStatisticsDto
    ) {}

    public function getVehicleStatisticsDto(): VehicleStatisticsDto
    {
        return $this->vehicleStatisticsDto;
    }
    
    public function getTaskStatisticsDto(): TaskStatisticsDto
    {
        return $this->taskStatisticsDto;
    }
    
    public function getJobStatisticsDto(): JobStatisticsDto
    {
        return $this->jobStatisticsDto;
    }
}
