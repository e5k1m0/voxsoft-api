<?php

/**
 * Exemple : chercher une carte à collectionner et lire sa cote par finition
 *
 * On cherche « pikachu 58/102 » dans le catalogue Pokémon, puis on demande
 * la fiche complète de la première carte trouvée : une cote par finition,
 * la fiabilité de la cote et sa fourchette.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Voxsoft\Client;
use Voxsoft\ApiException;

// --- Configuration ---
$apiKey = 'VOTRE_CLÉ_API';  // Remplacez par votre clé (obtenue sur voxsoft.fr)

$client = new Client($apiKey);

try {
    // 1) Recherche : nom, numéro ou code de série ; jeu facultatif (pokemon, magic, one-piece)
    $found = $client->searchCards('pikachu 58/102', 'pokemon', 'card', 5);

    if ($found['count'] === 0) {
        exit("Aucune carte trouvée.\n");
    }

    // la recherche ne donne pas de cote : elle sert à trouver la carte
    foreach ($found['cards'] as $row) {
        echo "#{$row['id']} {$row['title']} - {$row['series']} " . ($row['number_label'] ?? '') . "\n";
    }
    echo "Jetons consommés : {$found['meta']['credits_used']}\n\n";

    // 2) Fiche complète de la première carte
    $card = $client->getCard($found['cards'][0]['id']);

    echo "=== {$card['title']} ===\n";
    echo "{$card['card']['game']} · {$card['card']['series']} · {$card['card']['number_label']}\n";

    if (isset($card['buyback'])) {
        $buyback = $card['buyback'];
        echo "\n--- Cote par finition ---\n";
        foreach ($buyback['quotes'] as $quote) {
            echo "{$quote['label']} : {$quote['argus']} {$buyback['currency']}\n";
        }
        echo "Fiabilité : {$buyback['reliability']}/100 ({$buyback['reliability_label']})\n";
    } else {
        echo "Pas encore de cote pour cette carte.\n";
    }

} catch (ApiException $e) {
    echo "Erreur API ({$e->getErrorCode()}) : {$e->getMessage()}\n";
    echo "HTTP {$e->getHttpCode()}\n";

} catch (\Exception $e) {
    echo "Erreur : {$e->getMessage()}\n";
}
