<?php

/**
 * Exemple : fiche et cote d'un jeu vidéo par son EAN
 *
 * Interroge l'API pour Super Mario Land (Game Boy) et affiche la fiche, la cote
 * (jeu seul et complet en boîte pour un jeu rétro en cartouche), les offres relevées
 * et l'historique mensuel. Un champ inconnu est absent de la réponse : chaque bloc
 * est testé avant d'être lu.
 *
 * Documentation des champs : docs/jeux-video.md
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Voxsoft\Client;
use Voxsoft\ApiException;

$apiKey = getenv('VOXSOFT_API_KEY') ?: 'VOTRE_CLÉ_API';
$ean    = '0045496460402';   // Super Mario Land - Nintendo Classics

$client = new Client($apiKey);

try {
    $data = $client->getByEan($ean);

    if ($data['universe'] !== 'videogame') {
        exit("Ce code est un livre : voir docs/bd-manga-comics.md\n");
    }

    echo "=== {$data['title']} ===\n";
    if (isset($data['platform'])) {
        echo "Plateforme : {$data['platform']['label']} ({$data['platform']['brand']})\n";
    }
    if (isset($data['release_date'])) {
        echo "Sortie     : {$data['release_date']}\n";
    }

    // Cote
    $buyback  = $data['buyback'];
    $currency = $buyback['currency'];
    echo "\n--- Cote ---\n";
    if (!isset($buyback['argus'])) {
        echo "Pas de cote pour ce jeu.\n";
    } elseif (isset($buyback['retrogaming']['loose'], $buyback['retrogaming']['cib'])) {
        // rétro en cartouche : deux cotes
        echo "Jeu seul           : {$buyback['retrogaming']['loose']} {$currency}\n";
        echo "Complet en boîte   : {$buyback['retrogaming']['cib']} {$currency}\n";
    } else {
        echo "Cote               : {$buyback['argus']} {$currency}\n";
    }
    if (($buyback['source'] ?? '') === 'derived_from_evolution_30') {
        echo "(valeur estimée à partir des prix relevés sur 30 jours)\n";
    }

    // Offres relevées : elles justifient la cote
    if (!empty($data['marketplaces']['offers'])) {
        echo "\n--- Offres relevées ---\n";
        foreach ($data['marketplaces']['offers'] as $offer) {
            $price = isset($offer['total']) ? number_format($offer['total'], 2, ',', ' ') . " {$currency}" : 'prix inconnu';
            echo "{$offer['marketplace']} : {$price}" . (isset($offer['link']) ? "  {$offer['link']}" : '') . "\n";
        }
    }
    if (isset($data['marketplaces']['best'])) {
        $best = $data['marketplaces']['best'];
        echo "Meilleur prix sur 30 jours : {$best['total']} {$currency} ({$best['marketplace']})\n";
    }

    // Historique
    if (!empty($data['history']['months'])) {
        echo "\n--- Historique ---\n";
        foreach ($data['history']['months'] as $month) {
            echo "{$month['period']} : {$month['median_buyback']} {$currency}\n";
        }
    }

    echo "\nJetons consommés : {$data['meta']['credits_used']}, restants : {$data['meta']['credits_left']}\n";

} catch (ApiException $e) {
    echo "Erreur API ({$e->getErrorCode()}, HTTP {$e->getHttpCode()}) : {$e->getMessage()}\n";
} catch (\Exception $e) {
    echo "Erreur : {$e->getMessage()}\n";
}
