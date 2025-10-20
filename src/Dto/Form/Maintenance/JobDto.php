<?php

declare(strict_types=1);

namespace App\Dto\Form\Maintenance;

use App\Entity\Maintenance\Job;
use App\Entity\Vehicle;
use App\Enum\Maintenance\Status;
use DateTimeImmutable;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

final class JobDto
{
    #[Assert\NotNull]
    private ?Collection $tasks = null;
    
    #[Assert\NotNull]
    private ?Vehicle $vehicle = null;

    #[Assert\NotBlank]
    private ?DateTimeImmutable $dueDate = null;

    #[Assert\NotBlank]
    private ?Status $status = null;

    public static function fromEntity(Job $job): self
    {
        $dto = new self();

        $dto->tasks = $job->getTask(); 
        $dto->vehicle = $job->getVehicle();
        $dto->dueDate = $job->getDueDate(); 
        $dto->status = $job->getStatus();

        return $dto;
    }

    public static function create(
        Collection $tasks,
        Vehicle $vehicle,
        DateTimeImmutable $dueDate,
        Status $status
    ): self {
        $dto = new self();

        $dto->tasks = $tasks;
        $dto->vehicle = $vehicle;
        $dto->dueDate = $dueDate;
        $dto->status = $status;

        return $dto;
    }

    public function toEntity(?Job $job = null): Job
    {
        $job = $job ?? new Job();

        foreach ($this->tasks as $task) {
            $job->addTask($task);
        }
        $job->setVehicle($this->vehicle);
        $job->setDueDate($this->dueDate);
        $job->setStatus($this->status);

        return $job;
    }
    
    public function getTasks(): ?Collection
    {
        return $this->tasks;
    }

    public function setTasks(?Collection $tasks): self {
        $this->tasks = $tasks;

        return $this;
    }
    
    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(?Vehicle $vehicle): self {
        $this->vehicle = $vehicle;

        return $this;
    }    

    public function getDueDate(): ?DateTimeImmutable
    {
        return $this->dueDate;
    }

    public function setDueDate(?DateTimeImmutable $dueDate): self {
        $this->dueDate = $dueDate;

        return $this;
    }

    public function getStatus(): ?Status
    {
        return $this->status;
    }

    public function setStatus(?Status $status): self {
        $this->status = $status;

        return $this;
    }
}