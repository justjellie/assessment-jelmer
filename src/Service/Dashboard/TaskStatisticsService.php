<?php

namespace App\Service\Dashboard;

use App\Dto\Dashboard\TaskStatisticsDto;
use App\Repository\Maintenance\TaskRepository;

class TaskStatisticsService
{
    public function __construct(
        private TaskRepository $taskRepository,
    ) {}
    
    public function getTaskStatistics(): TaskStatisticsDto {
        // Dit zou ook in een null return kunnen zijn in de repository
        $avarageIntervalKm = $this->taskRepository->getAvarageIntervalKm();
        $avarageIntervalDays = $this->taskRepository->getAvarageIntervalDays();

        return new TaskStatisticsDto(
            $avarageIntervalKm,
            $avarageIntervalDays,
        );
    }
}
