<?php

namespace App\Service;

use App\Entity\AnimalScore;
use App\Form\Public\AnimalScoreDTO;
use Doctrine\ORM\EntityManagerInterface;

readonly class AnimalScoreService
{
    public const int MAX_SCORES_BY_USER = 3;

    public function __construct(
        private EntityManagerInterface $em,
    ) {

    }

    public function save(AnimalScoreDTO $animalScoreDTO): AnimalScore
    {
        $animalScore = new AnimalScore();
        $this->em->persist($animalScore);
        $animalScoreDTO->fill($animalScore);

        $count = $this->countScoreByUsername($animalScoreDTO->username);
        if ($count >= self::MAX_SCORES_BY_USER) {
            $oldestScore = $this->em->getRepository(AnimalScore::class)->getOldestScore($animalScoreDTO->username);
            $oldestScore->unSelect();
        }

        // That way, we save on the same transaction the new Score and deselect of the oldest one
        $this->em->flush();

        return $animalScore;
    }

    public function listAll(): array
    {
        return $this->em->getRepository(AnimalScore::class)->listAll();
    }

    public function countScoreByUsername(string $username): int
    {
        return $this->em->getRepository(AnimalScore::class)->countByUsername($username);
    }

    public function getAllScoresByUsername(string $username): array
    {
        return $this->em->getRepository(AnimalScore::class)->findBy(['username' => $username]);
    }

    public function setScoreAsUnselected(string $username, string $scoreId): AnimalScore
    {
        $latestScore = $this->em->getRepository(AnimalScore::class)->getNewestScore($username);

        if ($latestScore->id->__toString() === $scoreId) {
            throw new \RuntimeException("Impossible to unselect the latest score");
        }

        $scoreToUnselect = $this->em->getRepository(AnimalScore::class)->findOneBy(['username' => $username, 'id' => $scoreId]);

        $scoreToUnselect->unSelect();
        $this->em->flush();

        return $scoreToUnselect;
    }

    public function setScoreAsSelected(string $username, string $scoreId): AnimalScore
    {
        $scoreToSelect = $this->em->getRepository(AnimalScore::class)->findOneBy(['username' => $username, 'id' => $scoreId]);

        $activeScoresCount = $this->em->getRepository(AnimalScore::class)->countByUsername($username, true);
        if ($activeScoresCount >= self::MAX_SCORES_BY_USER) {
            throw new \RuntimeException('Impossible to select a Score, max limit reached : '.self::MAX_SCORES_BY_USER);
        }

        $scoreToSelect->select();

        $this->em->flush();

        return $scoreToSelect;
    }

}