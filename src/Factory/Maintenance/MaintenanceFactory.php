<?php

namespace App\Factory\Maintenance;

use App\Repository\Maintenance\TaskRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManagerInterface;

readonly class MaintenanceFactory
{
    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function getLatestJobs(int $limit): Collection
    {
        $tasks = $this->taskRepository->findBy([], ['createdAt' => 'DESC'], $limit);

        return new ArrayCollection($tasks);
    }
    

    public function updateJob(): Task
    {
        $entity = $vehicleDto->toEntity();

        // Dit geeft de mogelijkheid om later extra logica toe te voegen bij het creëren van een voertuig

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }

    public function updateVehicle(Vehicle $vehicle, VehicleDto $vehicleDto): Vehicle
    {
        $entity = $vehicleDto->toEntity($vehicle);

        // Hierdoor kan je extra logica toevoegen bij het updaten van een voertuig
        // Bijvoorbeeld de logging of een API call naar een extern systeem
        
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }
}