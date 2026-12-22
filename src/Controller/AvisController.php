<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;

final class AvisController extends AbstractController
{
    #[IsCsrfTokenValid(('envoyer_avis'), tokenKey: 'token', methods: ['POST'])]
    #[Route('/{slug}/envoyer_avis', name: 'app_film_avis_form')]
    public function index(): Response
    {
        return $this->redirectToRoute('app_film_avis');
    }
}
