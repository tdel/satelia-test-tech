<?php

namespace App\Entity;

use App\Repository\AnimalScoreRepository;
use Ramsey\Uuid\Uuid;

use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\UuidInterface;

#[ORM\Entity(repositoryClass: AnimalScoreRepository::class)]
class AnimalScore
{

    public const SCORE_MIN = 0;
    public const SCORE_MAX = 100;

    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private(set) UuidInterface $id;

    #[ORM\Column(type: 'string', unique: true)]
    private(set) ?string $username = null;

    #[ORM\Column(type: 'string')]
    private(set) string $animalname;

    #[ORM\Column(type: 'integer')]
    private(set) int $score;

    public function __construct()
    {
        $this->id = Uuid::uuid7();
    }


    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function setAnimalname(string $animalname): self
    {
        $this->animalname = strtolower($animalname);
        return $this;
    }

    public function setScore(int $score): self
    {
        if ($score > self::SCORE_MAX || $score < self::SCORE_MIN) {
            throw new \InvalidArgumentException('Score must be between 0 and 100');
        }

        $this->score = $score;
        return $this;
    }



}