<?php

namespace App\Repository;

use App\Entity\Player;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Player>
 */
class PlayerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Player::class);
    }

    public function findAllWithTeam(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.team', 't')
            ->addSelect('t')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
