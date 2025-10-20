<?php

namespace App\Entity\Maintenance;

use App\Enum\Maintenance\Task as TaskEnum;
use App\Repository\Maintenance\TaskRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TaskRepository::class)]
class Task
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TaskEnum::class)]
    private ?TaskEnum $name = null;

    #[ORM\Column]
    private ?int $intervalKm = null;

    #[ORM\Column]
    private ?int $intervalDays = null;

    #[ORM\ManyToOne(inversedBy: 'task')]
    private ?Job $job = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?TaskEnum
    {
        return $this->name;
    }

    public function setName(TaskEnum $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getIntervalKm(): ?int
    {
        return $this->intervalKm;
    }

    public function setIntervalKm(int $intervalKm): static
    {
        $this->intervalKm = $intervalKm;

        return $this;
    }

    public function getIntervalDays(): ?int
    {
        return $this->intervalDays;
    }

    public function setIntervalDays(int $intervalDays): static
    {
        $this->intervalDays = $intervalDays;

        return $this;
    }

    public function getJob(): ?Job
    {
        return $this->job;
    }

    public function setJob(?Job $job): static
    {
        $this->job = $job;

        return $this;
    }
}
