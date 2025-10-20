<?php

namespace App\Factory\Maintenance;

use App\Dto\Form\Maintenance\TaskDto;
use App\Entity\Maintenance\Task;
use App\Repository\Maintenance\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;

readonly class TaskFactory
{
    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function getTasks() {
        return $this->taskRepository->findAll();
    }

    public function createTask(TaskDto $taskDto): Task
    {
        $entity = $taskDto->toEntity();

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }
    
    public function updateTask(Task $task, TaskDto $taskDto): Task
    {
        $entity = $taskDto->toEntity($task);
        
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }
}