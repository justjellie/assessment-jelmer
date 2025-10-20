<?php

namespace App\Dto\Vehicle;

use App\Enum\Vehicle\Make;

class ListItemDto
{
    public function __construct(
        private int $id,
        private Make $make,
        private string $model,
        private string $name
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getMake(): Make
    {
        return $this->make;
    }
    
    public function getModel(): string
    {
        return $this->model;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
