<?php

namespace App\Dto\Dashboard;

use App\Enum\Vehicle\Make;
use Doctrine\Common\Collections\ArrayCollection;

class VehicleStatisticsDto
{
    public function __construct(
        private readonly Make $mostChosenMake,
        private readonly int $totalVehiclesCount,
        private readonly ArrayCollection $lastTenVehicles
    ) {}

    public function getMostChosenMake(): Make
    {
        return $this->mostChosenMake;
    }

    public function getTotalVehiclesCount(): int
    {
        return $this->totalVehiclesCount;
    }
    
    public function getLastTenVehicles(): ArrayCollection
    {
        return $this->lastTenVehicles;
    }
}
