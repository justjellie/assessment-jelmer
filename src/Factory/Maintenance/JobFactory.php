<?php

namespace App\Factory\Maintenance;

use App\Entity\Maintenance\Job;
use App\Dto\Form\Maintenance\JobDto;
use App\Repository\Maintenance\JobRepository;
use App\Repository\Maintenance\TaskRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManagerInterface;

readonly class JobFactory
{
    public function __construct(
        private readonly JobRepository $jobRepository,
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function getAllJobs(): Collection
    {
        $jobs = $this->jobRepository->findAll();

        return new ArrayCollection($jobs);
    }

    public function getLatestJobs(int $limit): Collection
    {
        $jobs = $this->jobRepository->findBy([], ['id' => 'DESC'], $limit);

        return new ArrayCollection($jobs);
    }
    

    public function createJob(JobDto $jobDto): Job
    {
        $entity = $jobDto->toEntity();

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }

    public function updateJob(Job $job, JobDto $jobDto): Job
    {
        $entity = $jobDto->toEntity($job);
        
        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $entity;
    }
}