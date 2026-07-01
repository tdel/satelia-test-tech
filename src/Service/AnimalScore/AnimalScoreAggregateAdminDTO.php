<?php

namespace App\Service\AnimalScore;

class AnimalScoreAggregateAdminDTO
{

    public function __construct(
        public string $animalName,
        public int $count,
        public float $avgScore,
    ) {

    }
}