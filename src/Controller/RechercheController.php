<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RechercheController extends AbstractController
{
    // fournit les films à JS pour l'affichage dynamique de la recherche
    #[Route('/recherche', name: 'app_recherche', methods:['GET'])]
    public function rechercheFilms(Request $request, FilmRepository $filmRepository): Response
    {
        // Lit le texte saisi dans l'input et envoyé par JS après ?inputRecherche= dans l'URL
        $filmSaisi = $request->query->getString('inputRecherche');
        
        // retire les espaces avant et après
        $filmSaisiFormate = trim($filmSaisi);
        
        // si rien n'est saisi, envoie une liste vide
        if ($filmSaisiFormate === '') {
            return new Response('');
        }
        
        // récupère les films dans la BDD
        // permet de lancer une requête sur l'entité film à partir de texte saisi incomplet (lui donne l'alias f)
        $films = $filmRepository->createQueryBuilder('f')
            // Garde les films dont le titre correspond au motif :titre.
            ->andWhere('f.titre LIKE :titre')
            // Les % autorisent du texte avant et après la saisie.
            ->setParameter('titre', '%' . $filmSaisiFormate . '%')
            // Trie les films par titre, dans l’ordre alphabétique.
            ->orderBy('f.titre', 'ASC')
            // Construit la requête Doctrine à partir des critères précédents.
            ->getQuery()
            // Exécute la requête et récupère les films dans un tableau.
            ->getResult();

        //renvoie les données au template
        return $this->render('recherche/_resultats.html.twig', [
            'films' => $films
        ]);
    }
}
