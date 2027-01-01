<?php

namespace App\Controller\Admin;

use App\Form\ModifierAvisType;
use App\Repository\FilmRepository;
use App\Services\AvisService;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController as ControllerAbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use MongoDB\Driver\Exception\RuntimeException as MongoDBRuntimeException;
use Symfony\Component\Form\FormError;

class AvisCrudController extends ControllerAbstractController
{
    // afficher tous les avis
    #[AdminRoute('/avis', name: 'avis')]
    public function afficherAvis(AvisService $avisService, FilmRepository $filmRepository) : Response
    {
        $allAvis = $avisService->afficherAllAvis();

        $titresFilms = [];

        foreach ($allAvis as $avis) {
            $film = $filmRepository->find($avis['filmId']);

            if ($film) {
                $titresFilms[$film->getId()] = $film->getTitre();
            }
        };

        return $this->render('admin/avis.html.twig', [
            'allAvis' => $allAvis,
            'titreFilm' => $titresFilms
        ]);
    }

    // afficher un avis par son id OU enregistre la modification d'un statut sur l'avis
    #[AdminRoute('/avis/details/{id}', name: 'avis_details')]
    public function modifierAvis(Request $request, AvisService $avisService, string $id, FilmRepository $filmRepository) : Response
    {
        $avis = $avisService->afficherAvisSelonId($id);

        if (!$avis) {
            throw $this->createNotFoundException('Avis introuvable.');
        }

        $film = $filmRepository->find($avis['filmId']);
        $titreFilm[$avis['filmId']] = $film?->getTitre() ?? 'Film introuvable';

        $form = $this->createForm(ModifierAvisType::class, [
            'statut' => $avis['statut'] ?? 'en attente',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $statut = $form->get('statut')->getData();

            try {
                $avisService->modifierAvis($id, $statut);

                return $this->redirectToRoute('admin_avis');

            } catch (MongoDBRuntimeException $exception) {
                $form->addError(new FormError(
                    'La modification n\'a pas pu être enregistrée. Réessayez dans quelques instants.'
                ));
            }
        }

        return $this->render('admin/avisDetails.html.twig', [
            'avis' => $avis,
            'titreFilm' => $titreFilm,
            'form' => $form->createView()
        ]);
    }
}
