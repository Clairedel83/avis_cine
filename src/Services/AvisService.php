<?php

namespace App\Services;

use App\Entity\Film;
use MongoDB\BSON\ObjectId;
use MongoDB\Client;
use MongoDB\Collection;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class AvisService
{
    private Collection $collection;

    public function __construct(#[Autowire(service: 'doctrine_mongodb.odm.default_connection')] Client $client, #[Autowire('%env(MONGODB_DB)%')] string $databaseName)
    {
        $this->collection = $client->selectDatabase($databaseName)->selectCollection('avis');
    }

    // crée le document mongoDB avis
    public function creerAvis(Film $film, int $note, string $commentaire, string $statut): void
    {
        $document = [
            'filmId' => $film->getId(),
            'note' => $note,
            'commentaire' => $commentaire,
            'statut' => $statut
        ];

        $this->collection->insertOne($document);
    }

    // lire les avis dans l'administration (CRUD)
    public function afficherAllAvis() : array
    {
        $avis = $this->collection->find();

        return $avis->toArray();
    }

    // lire un avis selon son id
    public function afficherAvisSelonId(string $id)
    {
        $avis = $this->collection->findOne(
            // identifie chaque avis par son id mongoDB
            // Convertit l'identifiant reçu sous forme de texte en ObjectId.
            ['_id' => new ObjectId($id)],
        );

        return $avis;
    }

    // lire les avis sur la page de chaque film
    public function afficherFilmAvis(Film $film, string $statut) : array
    {
        $filmAvis = $this->collection->find([
            'filmId' => $film->getId(),
            'statut' => $statut
        ]);

        return $filmAvis->toArray();
    }

    // modifier les documents mongoDB avis (statut)
    public function modifierAvis(string $id, string $statut) : bool
    {
        $resultat = $this->collection->updateOne(
            // identifie chaque avis par son id mongoDB
            // Convertit l'identifiant reçu sous forme de texte en ObjectId.
            ['_id' => new ObjectId($id)],
            // permet la mise à jour du champ statut
            ['$set' => ['statut' => $statut]]
        );

        // Indique si l'avis a été trouvé : message d'erreur éventuelle dans le controller
        return $resultat->getMatchedCount() === 1;
    }
}
