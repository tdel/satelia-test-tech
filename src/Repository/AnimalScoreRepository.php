<?php

namespace App\Repository;

use App\Entity\AnimalScore;
use Doctrine\ORM\EntityRepository;

class AnimalScoreRepository extends EntityRepository
{

    public function listAll(): array
    {
        return $this->createQueryBuilder('a')
                    ->select('NEW App\Service\AnimalScore\AnimalScoreAggregateAdminDTO(a.animalname, COUNT(a.username), AVG(a.score))')
                    ->where('a.selected = 1')
                    ->orderBy('COUNT(a.username)', 'DESC')
                    ->groupBy('a.animalname')
                    ->getQuery()
                    ->getResult();
    }

    public function countByUsername(string $username, bool $selectedOnly = false): int
    {
        $qbu = $this->createQueryBuilder('a')
            ->select('COUNT(a)')
            ->where('a.username = :username')
            ->setParameter('username', $username);

        if ($selectedOnly) {
            $qbu->andWhere('a.selected = 1');
        }

        return
            $qbu->getQuery()
            ->getSingleScalarResult();
    }

    public function getOldestScore(string $username): AnimalScore
    {
        $animalScore = $this->createQueryBuilder('a')
            ->select('a')
            ->where('a.username = :username')
            ->setParameter('username', $username)
            ->orderBy('a.id', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (null === $animalScore) {
            throw new \RuntimeException(
                sprintf("User %s should have at least 1 score", $username)
            );
        }

        return $animalScore;
    }

    public function getNewestScore(string $username): AnimalScore
    {
        $animalScore = $this->createQueryBuilder('a')
            ->select('a')
            ->where('a.username = :username')
            ->setParameter('username', $username)
            ->orderBy('a.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (null === $animalScore) {
            throw new \RuntimeException(
                sprintf("User %s should have at least 1 score", $username)
            );
        }

        return $animalScore;
    }
}