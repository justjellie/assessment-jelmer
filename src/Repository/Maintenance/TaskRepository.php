<?php

namespace App\Repository\Maintenance;

use App\Entity\Maintenance\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    public function getAvarageIntervalKm(): int
    {
        // TODO: retrieve data from database
        return random_int(50000, 100000);
    }

    public function getAvarageIntervalDays(): int
    {
        // TODO: retrieve data from database
        return random_int(100, 300);
    }

}
