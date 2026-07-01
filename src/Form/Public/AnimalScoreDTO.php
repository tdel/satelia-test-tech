<?php

namespace App\Form\Public;

use App\Entity\AnimalScore;

class AnimalScoreDTO
{

    public string $username;
    public string $animalname;
    public int $score;

    public function fill(AnimalScore $animalScore): void
    {
        if ($animalScore->username === null) {
            $animalScore->setUsername($this->username);
        }

        $animalScore->setAnimalname($this->animalname);
        $animalScore->setScore($this->score);
    }

}