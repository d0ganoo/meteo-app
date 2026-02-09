<?php

namespace App\Repository;

use App\Entity\Favorite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Favorite>
 */
class FavoriteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favorite::class);
    }

    /**
     * Find all favorites ordered by creation date.
     *
     * @return Favorite[]
     */
    public function findAllOrderedByCreatedAt(): array
    {
        return $this->findBy([], ['createdAt' => 'DESC']);
    }

    /**
     * Find favorites by latitude and longitude.
     */
    public function findByCoordinates(float $latitude, float $longitude): ?Favorite
    {
        return $this->findOneBy([
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }
}
