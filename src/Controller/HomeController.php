<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(FilmRepository $filmRepository): Response
    {
        // récupère tous les films de la BDD
        $films = $filmRepository->findAll();

        return $this->render('pages/accueil.html.twig', [
            'films' => $films,
        ]);
    }

    #[Route('/toutes-les-sorties', name: 'app_all_films')]
    public function all_films(FilmRepository $filmRepository): Response
    {
        // récupère tous les films de la BDD
        $films = $filmRepository->findAll();

        return $this->render('pages/all_films.html.twig', [
            'films' => $films,
        ]);
    }

    #[Route('/{slug}', name: 'app_film')]
    public function film(string $slug, FilmRepository $filmRepository): Response
    {
        // récupère tous les films de la BDD
        $film = $filmRepository->findOneBy([
            'slug' => $slug
        ]);

        if (!$film) {
            return $this->redirectToRoute('app_home');
        };

        return $this->render('pages/film.html.twig', [
            'film' => $film,
        ]);
    }
}
