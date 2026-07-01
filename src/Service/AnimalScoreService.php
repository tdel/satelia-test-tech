<?php

namespace App\Service;

use App\Entity\AnimalScore;
use App\Form\Public\AnimalScoreDTO;
use App\Repository\AnimalScoreRepository;
use Doctrine\ORM\EntityManagerInterface;

readonly class AnimalScoreService
{

    public function __construct(
        private EntityManagerInterface $em,
    ) {

    }

    public function save(AnimalScoreDTO $animalScoreDTO): AnimalScore
    {
        $animalScore = $this->em->getRepository(AnimalScore::class)->findOneBy(['username' => $animalScoreDTO->username]);
        if (null === $animalScore) {
            $animalScore = new AnimalScore();
            $this->em->persist($animalScore);
        }

        $animalScoreDTO->fill($animalScore);
        $this->em->flush();

        return $animalScore;
    }

    public function listAll(): array
    {
        return $this->em->getRepository(AnimalScore::class)->listAll();
    }
}