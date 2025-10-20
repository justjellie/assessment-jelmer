<?php

namespace App\Twig;

use App\Enum\Maintenance\Task;
use Twig\Extension\AbstractExtension;
use App\Factory\Vehicle\VehicleFactory;
use Doctrine\Common\Collections\Collection;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function __construct(
        private readonly VehicleFactory $vehicleFactory
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('all_maintenance_tasks', [$this, 'getAllMaintenanceTasks']),
            new TwigFunction('get_all_vehicles', [$this, 'getAllVehicles']),
        ];
    }

    public function getAllMaintenanceTasks()
    {
        return Task::cases();
    }

    public function getAllVehicles(): Collection
    {
        $vehicles = $this->vehicleFactory->getVehicleList();

        return $vehicles;
    }
}
