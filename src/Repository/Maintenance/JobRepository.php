<?php

namespace App\Repository\Maintenance;

use App\Entity\Maintenance\Job;
use App\Enum\Maintenance\Status;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class JobRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Job::class);
    }

    public function getCompletedJobs(): int
    {
        return $this->count(['status' => Status::COMPLETED]);
    }

    public function getCancelledJobs(): int
    {
        return $this->count(['status' => Status::CANCELLED]);
    }

    public function getActiveJobs(): int
    {
        return (int) $this->createQueryBuilder('job')
        ->select('COUNT(job.id)')
        ->where('job.status NOT IN (:excluded)')
        ->setParameter('excluded', [
            Status::CANCELLED,
            Status::COMPLETED
        ])
        ->getQuery()
        ->getSingleScalarResult();
    }
}
