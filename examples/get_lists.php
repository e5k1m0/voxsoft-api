<?php

/**
 * Listes : les meilleures ventes d'une console, puis les nouveautés manga.
 *
 * Chaque liste coûte 100 jetons : gardez-la de votre côté plutôt que de la redemander.
 *
 *   VOXSOFT_API_KEY=... php examples/get_lists.php ps5 manga
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Voxsoft\ApiException;
use Voxsoft\Client;

$client = new Client((string) getenv('VOXSOFT_API_KEY'));
$platform = $argv[1] ?? 'ps5';
$category = $argv[2] ?? 'manga';

try {
    // consoles qui ont une liste (1 jeton)
    $codes = array_column($client->getPlatforms()['platforms'], 'code');
    if (!in_array($platform, $codes, true)) {
        exit("Console hors liste : {$platform}. Consoles en vente : " . implode(', ', $codes) . "\n");
    }

    // top 100 avec la cote (100 jetons)
    $top = $client->getGameTop($platform);
    echo "Top {$platform} :\n";
    foreach (array_slice($top['items'], 0, 10) as $item) {
        $argus = isset($item['argus']) ? $item['argus'] . ' EUR' : 'pas encore de cote';
        echo sprintf("  %3d. %s (%s) : %s\n", $item['rank'], $item['title'], $item['ean'], $argus);
    }

    // nouveautés, sans cote (100 jetons) : la cote se demande ensuite par getByEan(), à 1 jeton
    $releases = $client->getBookReleases($category);
    echo "\nNouveautés {$category} du {$releases['released_from']} au {$releases['released_to']} : {$releases['count']} titres\n";
    foreach (array_slice($releases['items'], 0, 10) as $item) {
        echo "  {$item['release_date']}  {$item['title']} ({$item['ean']})\n";
    }

    echo "\nJetons restants : {$releases['meta']['credits_left']}\n";
} catch (ApiException $e) {
    echo "Erreur API {$e->getHttpCode()} ({$e->getErrorCode()}) : {$e->getMessage()}\n";
}
