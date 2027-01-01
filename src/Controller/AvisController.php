<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use App\Services\AvisService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use MongoDB\Driver\Exception\RuntimeException as MongoDBRuntimeException;

final class AvisController extends AbstractController
{
    #[IsCsrfTokenValid(('envoyer_avis'), tokenKey: 'token', methods: ['POST'])]
    #[Route('/{slug}/envoyer_avis', name: 'app_film_avis_form', methods: ['POST'])]
    public function index(FilmRepository $filmRepository, string $slug, Request $request, AvisService $avisService): Response
    {
        // récupère le film concerné dans la BDD
        $film = $filmRepository->findOneBy([
            'slug' => $slug
        ]);

        // vérifie que le film existe
        if ($film === null) {
            throw $this->createNotFoundException('Ce film est introuvable.');
        }

        // récupère les éléments du formulaire
        $noteRecue = $request->request->getString('note');
        $commentaire = trim($request->request->getString('commentaire'));
        $erreurs = [];
        $note = null;

        $statut = 'en attente';

        // vérifie que la note reçue est saisie
        // vérifie que la note reçue est comprise entre 1 et 5
        // vérifie que la note reçue est un entier
        if ($noteRecue === '') {
            $erreurs['note'] = 'Merci de sélectionner une note.';
        } elseif (!in_array($noteRecue, ['1', '2', '3', '4', '5'], true)) {
            $erreurs['note'] = 'La note doit être comprise entre 1 et 5.';
        } else {
            $note = (int) $noteRecue;
        }

        // vérifie que le commentaire est saisi 
        // vérifie que le commentaire fait au moins 50 caractères
        if ($commentaire === '') {
            $erreurs['commentaire'] = 'Merci de renseigner un commentaire.';
        } elseif (mb_strlen($commentaire) < 50) {
            $erreurs['commentaire'] = 'Votre commentaire doit faire au moins 50 caractères.';
        }

        // en cas d'erreur(s), réaffiche le formulaire avec les erreurs et les saisies de l'utilisateur
        if ($erreurs !== []) {
            return $this->render('avis/form.html.twig', [
                'film_selectionne' => $film,
                'erreurs' => $erreurs,
                'note_saisie' => $note,
                'commentaire' => $commentaire,
            ], new Response(status: Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        // enregistre l'avis comme document dans mongoDB
        try {
            $avisService->creerAvis($film, $note, $commentaire, $statut);
        } catch (MongoDBRuntimeException $exception) {
            return $this->render('avis/form.html.twig', [
                'film_selectionne' => $film,
                'note_saisie' => $note,
                'commentaire' => $commentaire,
                'statut' => $statut,
                'erreurs' => [
                    'general' => 'Votre avis n’a pas pu être enregistré. Réessayez dans quelques instants.',
                ],
            ], new Response(status: Response::HTTP_SERVICE_UNAVAILABLE));
        }

        $this->addFlash(
            'success',
            'Votre avis a bien été enregistré. Il sera affiché une fois validé par notre équipe.'
        );

        return $this->redirectToRoute('app_film', [
            'slug' => $film->getSlug()
        ]);

        // return $this->redirectToRoute('app_film_avis', [
        //     'slug' => $film->getSlug()
        //     ], Response::HTTP_SEE_OTHER
        // );
    }
}
