<?php

namespace App\Tests\Unit;

use App\Entity\AnimalScore;
use App\Form\Public\AnimalScoreDTO;
use App\Service\AnimalScoreService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class AnimalScoreServiceTest extends KernelTestCase
{

    public function testCantSaveScoreIfNotBetweenRangedValues()
    {
        self::bootKernel();
        $container = static::getContainer();

        $animalScoreService = $container->get(AnimalScoreService::class);

        $dto = new AnimalScoreDTO();
        $dto->animalname = $this->randomString(10);
        $dto->username = $this->randomString(10);
        $dto->score = AnimalScore::SCORE_MAX + 10;

        $this->expectException(\InvalidArgumentException::class);
        $animalScoreService->save($dto);

        $dto = new AnimalScoreDTO();
        $dto->animalname = $this->randomString(10);
        $dto->username = $this->randomString(10);
        $dto->score = AnimalScore::SCORE_MIN - 10;

        $this->expectException(\InvalidArgumentException::class);
        $animalScoreService->save($dto);
    }

    public function testSaveScore()
    {
        self::bootKernel();
        $container = static::getContainer();

        $animalScoreService = $container->get(AnimalScoreService::class);

        $dto = new AnimalScoreDTO();
        $dto->animalname = $this->randomString(10);
        $dto->username = $this->randomString(10);;
        $dto->score = AnimalScore::SCORE_MAX - 10;

        $animalScore = $animalScoreService->save($dto);
        $this->assertIsObject($animalScore);
    }

    public function testScoreShouldBeUpdated()
    {
        self::bootKernel();
        $container = static::getContainer();

        $animalScoreService = $container->get(AnimalScoreService::class);

        $username = $this->randomString(10);
        $animalname = $this->randomString(10);

        $dto = new AnimalScoreDTO();
        $dto->animalname = $animalname;
        $dto->username = $username;
        $dto->score = AnimalScore::SCORE_MAX - 10;

        $animalScore = $animalScoreService->save($dto);
        $this->assertIsObject($animalScore);

        $dto2 = new AnimalScoreDTO();
        $dto2->animalname = $animalname;
        $dto2->username = $username;
        $dto2->score = AnimalScore::SCORE_MIN + 10;

        $animalScore2 = $animalScoreService->save($dto2);
        $this->assertIsObject($animalScore2);

        $this->assertEquals($animalScore, $animalScore2);
    }


    public function testListAllShouldReturnAnArrayGroupedByAnimalNameOrderedByAvgScore()
    {
        self::bootKernel();
        $container = static::getContainer();

        $animalScoreService = $container->get(AnimalScoreService::class);

        $animalname1 = $this->randomString(10);

        $dto1 = new AnimalScoreDTO();
        $dto1->animalname = $animalname1;
        $dto1->username = $this->randomString(10);
        $dto1->score = AnimalScore::SCORE_MAX;

        $dto2 = new AnimalScoreDTO();
        $dto2->animalname = $animalname1;
        $dto2->username = $this->randomString(10);
        $dto2->score = AnimalScore::SCORE_MIN;

        $totalScore = 0;
        $dtos = [$dto1, $dto2];
        foreach ($dtos as $dto) {
            $animalScore = $animalScoreService->save($dto);
            $totalScore += $animalScore->score;
        }

        $avgScore = $totalScore / count($dtos);

        $result = $animalScoreService->listAll();
        $this->assertIsArray($result);

        foreach ($result as $line) {
            if ($line->animalname === $animalname1) { // be careful because we don't destroy others data prior this test
                $this->assertEquals($avgScore, $line->avgScore);
            }
        }
    }

    private function randomString(int $n): string
    {
        return bin2hex(\random_bytes($n / 2));
    }
}