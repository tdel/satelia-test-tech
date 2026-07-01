<?php

namespace App\Repository;

use Doctrine\ORM\EntityRepository;

class AnimalScoreRepository extends EntityRepository
{

    public function listAll(): array
    {
        return $this->createQueryBuilder('a')
                    ->select('NEW App\Service\AnimalScore\AnimalScoreAggregateAdminDTO(a.animalname, COUNT(a.username), AVG(a.score))')
                    ->orderBy('COUNT(a.username)', 'DESC')
                    ->groupBy('a.animalname')
                    ->getQuery()
                    ->getResult();
    }
}