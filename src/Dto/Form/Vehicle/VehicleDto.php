<?php

declare(strict_types=1);

namespace App\Dto\Form\Vehicle;

use App\Entity\Vehicle;
use App\Enum\Vehicle\Make;
use Symfony\Component\Validator\Constraints as Assert;

final class VehicleDto
{
    #[Assert\NotBlank]
    private ?string $name = null;

    #[Assert\NotBlank]
    private ?Make $make = null;

    #[Assert\NotBlank]
    private ?string $model = null;

    public static function fromEntity(Vehicle $vehicle): self
    {
        $dto = new self();

        $dto->name = $vehicle->getName();
        $dto->make = $vehicle->getMake();
        $dto->model = $vehicle->getModel();

        return $dto;
    }

    public static function create(
        ?string $name,
        ?Make $make,
        ?string $model
    ): self {
        $dto = new self();

        $dto->name = $name;
        $dto->make = $make;
        $dto->model = $model;

        return $dto;
    }

    public function toEntity(?Vehicle $vehicle = null): Vehicle
    {
        $vehicle = $vehicle ?? new Vehicle();

        $vehicle->setName($this->name);
        $vehicle->setMake($this->make);
        $vehicle->setModel($this->model);

        return $vehicle;
    }

    public function getMake(): ?Make
    {
        return $this->make;
    }

    public function setMake(?Make $make): self
    {
        $this->make = $make;
        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): self
    {
        $this->model = $model;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }
}