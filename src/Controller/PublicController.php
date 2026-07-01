<?php

namespace App\Controller;

use App\Form\Public\AnimalFormType;
use App\Form\Public\AnimalScoreDTO;
use App\Service\AnimalScoreService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\RedirectResponse;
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

            $count = $this->animalScoreService->countScoreByUsername($animalScore->username);
            if ($count >= AnimalScoreService::MAX_SCORES_BY_USER) {
                return $this->redirectToRoute('public_favorites', [
                    'username' => $animalScore->username,
                ]);
            }

            return $this->redirectToRoute('public_index');
        }

        show_form:
        return $this->render('public/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{username}/favorites', name: 'public_favorites', methods: ['GET'])]
    public function favorites(string $username): Response
    {
        $scores = $this->animalScoreService->getAllScoresByUsername($username);

        return $this->render('public/favorites.html.twig', [
            'scores' => $scores
        ]);
    }

    #[Route('/{username}/favorites/{scoreId}/unselect', name: 'public_favorite_one_unselect', methods: ['GET'])]
    public function unselectAsFavorite(string $username, string $scoreId): RedirectResponse
    {
        try {
            $animalScore = $this->animalScoreService->setScoreAsUnselected($username, $scoreId);
        } catch (\RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());

            return $this->redirectToRoute('public_favorites', [
                'username' => $username,
            ]);
        }

        if (false === $animalScore->selected) {
            $this->addFlash('success',
                sprintf("Score has been unselected as favorite [username: %s, animalname: %s, score: %s]",
                    $animalScore->username,
                    $animalScore->animalname,
                    $animalScore->score
                )
            );
        } else {
            $this->addFlash('error',
                sprintf("Score has not been unselected as favorite [username: %s, animalname: %s, score: %s]",
                    $animalScore->username,
                    $animalScore->animalname,
                    $animalScore->score
                )
            );
        }

        return $this->redirectToRoute('public_favorites', [
            'username' => $animalScore->username,
        ]);
    }

    #[Route('/{username}/favorites/{scoreId}/select', name: 'public_favorite_one_select', methods: ['GET'])]
    public function selectAsFavorite(string $username, string $scoreId): RedirectResponse
    {
        try {
            $animalScore = $this->animalScoreService->setScoreAsSelected($username, $scoreId);
        } catch (\RuntimeException $e) {
            $this->addFlash('error', $e->getMessage());

            return $this->redirectToRoute('public_favorites', [
                'username' => $username,
            ]);
        }

        if ($animalScore->selected) {
            $this->addFlash('success',
                sprintf("Score has been selected as favorite [username: %s, animalname: %s, score: %s]",
                    $animalScore->username,
                    $animalScore->animalname,
                    $animalScore->score
                )
            );
        } else {
            $this->addFlash('error',
                sprintf("Score has not been selected as favorite [username: %s, animalname: %s, score: %s]",
                    $animalScore->username,
                    $animalScore->animalname,
                    $animalScore->score
                )
            );
        }

        return $this->redirectToRoute('public_favorites', [
            'username' => $animalScore->username,
        ]);
    }
}