<?php

namespace App\Repository;

use App\Entity\Vehicle;
use App\Enum\Vehicle\Make;
use App\Exception\Statistics\Vehicle\UnknownVehicleMakeException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vehicle>
 */
class VehicleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vehicle::class);
    }

    public function getLatestVehicles(
        int $limit = 20
    ) {
        return $this->createQueryBuilder('vehicle')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function getMostChosenMake(): Make {
        $qb = $this->createQueryBuilder('vehicle')
            ->select('vehicle.make, COUNT(vehicle.id) AS make_count')
            ->groupBy('vehicle.make')
            ->orderBy('make_count', 'DESC')
            ->setMaxResults(1);

        $result = $qb->getQuery()->getOneOrNullResult();

        if (!$result) {
            throw new UnknownVehicleMakeException('No results found!');
        }

        return $result['make'];
    }

    public function getTotalVehicleCount(): int {
        return (int) $this->createQueryBuilder('vehicle')
            ->select('COUNT(vehicle.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
