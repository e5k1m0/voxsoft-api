# Client PHP

Client officiel, sans dépendance autre que les extensions `curl` et `json`.

```bash
composer require e5k1m0/voxsoft-api
```

PHP 7.4 ou plus.

## Créer le client

```php
use Voxsoft\Client;

$client = new Client(getenv('VOXSOFT_API_KEY'));
```

```php
public function __construct(string $apiKey, int $timeout = 15, string $baseUrl = 'https://api.voxsoft.fr')
```

| Paramètre | Description |
|---|---|
| `$apiKey` | Clé API. Gardez-la hors du code source (variable d'environnement, coffre de secrets) |
| `$timeout` | Délai maximal d'un appel, en secondes. Connexion : 5 secondes |
| `$baseUrl` | Adresse de l'API, à ne changer que pour un environnement de test |

Une clé vide lève `InvalidArgumentException`.

## Méthodes

Chaque méthode renvoie la réponse JSON décodée en tableau associatif, telle que la décrit la documentation de la
route.

| Méthode | Route | Coût | Documentation |
|---|---|---|---|
| `getByEan(string $code)` | `GET /v1/ean/{code}` | 1 jeton | [Jeux vidéo](jeux-video.md), [BD, mangas, comics](bd-manga-comics.md) |
| `searchCards(string $query, string $game = '', string $type = '', int $limit = 20)` | `GET /v1/cards/search` | 1 jeton par tranche de 10 résultats | [Recherche](cartes.md#recherche) |
| `getCard(int $id)` | `GET /v1/cards/{id}` | 1 jeton | [Fiche d'une carte](cartes.md#fiche-dune-carte) |
| `getCardQuotes(array $ids)` | `GET /v1/cards/quotes` | 1 jeton par carte | [Cotes d'une liste](cartes.md#cotes-dune-liste-de-cartes) |
| `getCardGames()` | `GET /v1/cards/games` | 1 jeton | [Jeux](cartes.md#jeux) |
| `getCardBlocs(string $game)` | `GET /v1/cards/blocs` | 1 jeton | [Blocs](cartes.md#blocs) |
| `getCardSeries(int $blocId)` | `GET /v1/cards/series?bloc=` | 1 jeton | [Séries](cartes.md#séries) |
| `getSeriesCards(int $seriesId)` | `GET /v1/cards/series/{id}` | 1 jeton par carte | [Cartes d'une série](cartes.md#cartes-dune-série) |
| `getPlatforms()` | `GET /v1/platforms` | 1 jeton | [Consoles en vente](listes.md#consoles-en-vente) |
| `getGameTop(string $platform)` | `GET /v1/games/top` | 100 jetons | [Top 100 d'une console](listes.md#top-100-dune-console) |
| `getGameReleases(string $platform = '')` | `GET /v1/games/releases` | 100 jetons | [Nouveautés jeux vidéo](listes.md#nouveautés-jeux-vidéo) |
| `getBookTop(string $category)` | `GET /v1/books/top` | 100 jetons | [Top 100 BD, mangas, comics](listes.md#top-100-bd-mangas-comics) |
| `getBookReleases(string $category)` | `GET /v1/books/releases` | 100 jetons | [Nouveautés BD, mangas, comics](listes.md#nouveautés-bd-mangas-comics) |

Contrôles faits avant l'envoi (`InvalidArgumentException`, aucun jeton consommé) :

- `getByEan` : le code doit avoir exactement 13 chiffres ;
- `searchCards` : au moins 2 caractères ;
- `getCard` : identifiant positif ;
- `getCardQuotes` : de 1 à 50 identifiants (les doublons et les valeurs nulles sont retirés) ;
- `getGameTop` : une console ;
- `getBookTop`, `getBookReleases` : `bd`, `manga` ou `comics`.

Une console qui n'est plus en vente est refusée par l'API (`ApiException`, `invalid_platform`), sans jeton consommé.

## Lire la réponse selon l'univers

`getByEan()` sert les jeux vidéo et les livres : lisez `universe`.

```php
$item = $client->getByEan($code);

switch ($item['universe']) {
    case 'videogame':
        $label = $item['title'] . ' (' . ($item['platform']['label'] ?? '') . ')';
        break;
    case 'book':
        $label = $item['title'] . ' - ' . ($item['book']['publisher'] ?? '');
        break;
}

// un champ inconnu est absent : toujours tester sa présence
$cote = $item['buyback']['argus'] ?? null;
```

## Erreurs

```php
use Voxsoft\ApiException;

try {
    $card = $client->getCard(513);
} catch (ApiException $e) {
    // l'API a répondu une erreur
    $e->getHttpCode();   // 404
    $e->getErrorCode();  // "not_found"
    $e->getMessage();    // "Carte inconnue."
} catch (\InvalidArgumentException $e) {
    // appel refusé par le client avant l'envoi
} catch (\RuntimeException $e) {
    // réseau, ou réponse illisible
}
```

`ApiException` hérite de `RuntimeException` : attrapez-la en premier. Les codes d'erreur sont listés dans
[Erreurs](erreurs.md).

Le client ne réessaie pas tout seul. Pour un `429` ou un `502`, voir [Réessayer](erreurs.md#réessayer).

## Exemples

- [`examples/get_item.php`](../examples/get_item.php) : fiche et cote d'un jeu vidéo par EAN.
- [`examples/get_card.php`](../examples/get_card.php) : recherche d'une carte, puis sa cote par finition.
- [`examples/get_lists.php`](../examples/get_lists.php) : top 100 d'une console et nouveautés manga.

## Sans le client

L'API est une API HTTP + JSON ordinaire : tout langage convient. La spécification [OpenAPI](../openapi.yaml) permet de
générer un client dans le langage de votre choix.
