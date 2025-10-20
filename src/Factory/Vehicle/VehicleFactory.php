<?php

namespace App\Factory\Vehicle;

use App\Dto\Form\Vehicle\VehicleDto;
use App\Dto\Vehicle\ListItemDto;
use App\Entity\Vehicle;
use App\Repository\VehicleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManagerInterface;

class VehicleFactory
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function getVehicleList(): Collection
    {
        $vehicles = $this->vehicleRepository->findAll();

        // Dit zou mogelijk verplaatst kunnen worden naar een serializer of een andere laag

        $collection = new ArrayCollection();

        foreach ($vehicles as $vehicle) {
            $collection->add(new ListItemDto(
                $vehicle->getId(),
                $vehicle->getMake(),
                $vehicle->getModel(),
                $vehicle->getName()
            ));
        }

        return $collection;
    }

    public function createVehicle(VehicleDto $vehicleDto): Vehicle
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