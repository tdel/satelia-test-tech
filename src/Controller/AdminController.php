<?php

namespace App\Controller;

use App\Service\AnimalScoreService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{

    public function __construct(
        private readonly AnimalScoreService $animalScoreService
    ) {

    }

    #[Route('/admin', name: 'admin_index', methods: ['GET'])]
    public function index(): Response
    {
        $result = $this->animalScoreService->listAll();

        return $this->render('admin/index.html.twig', [
            'result' => $result
        ]);
    }
}