<?php

namespace App\Services;

use App\Entity\Film;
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
    public function enregistrerAvis(Film $film, int $note, string $commentaire): void
    {
        $document = [
            'filmId' => $film->getId(),
            'note' => $note,
            'commentaire' => $commentaire
        ];

        $this->collection->insertOne($document);
    }
}
