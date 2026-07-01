<?php

namespace App\Controller;

use App\Form\Public\AnimalFormType;
use App\Form\Public\AnimalScoreDTO;
use App\Service\AnimalScoreService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PublicController extends AbstractController
{

    public function __construct(
        private readonly AnimalScoreService $animalScoreService
    ) {

    }

    #[Route('/', name: 'public_index', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        $animalScoreDTO = new AnimalScoreDTO();

        $form = $this->createForm(AnimalFormType::class, $animalScoreDTO);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $animalScore = $this->animalScoreService->save($animalScoreDTO);
            } catch (\Exception $e) {
                $form->addError(new FormError($e->getMessage()));

                goto show_form;
            }

            $this->addFlash('success',
                sprintf("Score has been saved [username: %s, animalname: %s, score: %s]",
                    $animalScore->username,
                    $animalScore->animalname,
                    $animalScore->score
                )
            );

            return $this->redirectToRoute('public_index');
        }

        show_form:
        return $this->render('public/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}