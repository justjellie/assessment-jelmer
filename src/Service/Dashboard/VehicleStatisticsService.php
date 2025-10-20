<?php
namespace App\Service\Dashboard;

use App\Exception\Statistics\Vehicle\UnknownVehicleMakeException;
use App\Dto\Dashboard\VehicleStatisticsDto;
use App\Repository\Maintenance\JobRepository;
use App\Repository\Maintenance\TaskRepository;
use App\Repository\VehicleRepository;
use Doctrine\Common\Collections\ArrayCollection;

class VehicleStatisticsService
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
        private JobRepository $jobRepository,
        private TaskRepository $taskRepository,
    ) {}
    
    public function getVehicleStatistics(): VehicleStatisticsDto {
        // Dit zou ook in een null return kunnen zijn in de repository
        try {
            $mostChosenMake = $this->vehicleRepository->getMostChosenMake();
        } catch(UnknownVehicleMakeException) {
            $mostChosenMake = null;
        }

        $latestVehicles = $this->vehicleRepository->getLatestVehicles(10);
        $totalVehicles = $this->vehicleRepository->getTotalVehicleCount();

        return new VehicleStatisticsDto(
            $mostChosenMake,
            $totalVehicles,
            new ArrayCollection($latestVehicles ?? [])
        );
    }
}
