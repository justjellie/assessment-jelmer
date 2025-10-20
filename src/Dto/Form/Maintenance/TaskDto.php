<?php

declare(strict_types=1);

namespace App\Dto\Form\Maintenance;

use App\Entity\Maintenance\Task;
use App\Enum\Maintenance\Task as TaskEnum;
use Symfony\Component\Validator\Constraints as Assert;

final class TaskDto
{
    #[Assert\NotBlank]
    private ?TaskEnum $name = null;

    #[Assert\NotBlank]
    private ?int $intervalKm = null;

    #[Assert\NotBlank]
    private ?int $intervalDays = null;

    public static function fromEntity(Task $task): self
    {
        $dto = new self();

        $dto->name = $task->getName();
        $dto->intervalKm = $task->getIntervalKm();
        $dto->intervalDays = $task->getIntervalDays();

        return $dto;
    }

    public static function create(
        ?TaskEnum $name,
        ?int $intervalKm,
        ?int $intervalDays
    ): self {
        $dto = new self();

        $dto->name = $name;
        $dto->intervalKm = $intervalKm;
        $dto->intervalDays = $intervalDays;

        return $dto;
    }

    public function toEntity(?Task $task = null): Task
    {
        $task = $task ?? new Task();

        $task->setName($this->name);
        $task->setIntervalKm($this->intervalKm);
        $task->setIntervalDays($this->intervalDays);

        return $task;
    }   
    
    public function getName(): ?TaskEnum
    {
        return $this->name;
    }

    public function setName(?TaskEnum $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getIntervalKm(): ?int
    {
        return $this->intervalKm;
    }

    public function setIntervalKm(?int $intervalKm): self
    {
        $this->intervalKm = $intervalKm;

        return $this;
    }

    public function getIntervalDays(): ?int
    {
        return $this->intervalDays;
    }

    public function setIntervalDays(?int $intervalDays): self
    {
        $this->intervalDays = $intervalDays;

        return $this;
    }
}