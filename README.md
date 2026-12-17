# API VoxSoft

Référentiel produit et cote d'occasion en euros, pour trois univers : jeux vidéo (rétro et récents), BD, mangas et
comics, cartes à collectionner Pokémon, Magic: The Gathering et One Piece Card Game.

Ce dépôt contient la documentation de référence de l'API, sa spécification OpenAPI et le client PHP officiel.

[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-8892BF.svg)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Packagist](https://img.shields.io/badge/packagist-e5k1m0%2Fvoxsoft--api-orange)](https://packagist.org/packages/e5k1m0/voxsoft-api)
[![OpenAPI](https://img.shields.io/badge/OpenAPI-3.1-6BA539.svg)](openapi.yaml)

L'API sert à trois choses, séparément ou ensemble :

- **décrire un produit** : à partir d'un EAN, d'un ISBN ou d'un numéro de carte, une fiche propre (titre, plateforme ou
  série, éditeur, auteurs, date de sortie, visuels) ;
- **coter** : la cote d'occasion en euros de chaque référence, pour fixer un prix de rachat ou de vente et suivre le
  marché ;
- **suivre le marché du neuf** : les 100 meilleures ventes et les nouveautés de chaque console en vente et de chaque
  univers de livres (BD, mangas, comics), avec leur code-barres, pour que votre catalogue reste à jour.

> English: product reference data and second-hand values in EUR, to describe and price items. Video games, retro and
> current (35,000 items, by EAN-13). Comics, manga and bandes dessinées (140,000 items by ISBN-13, 98 % priced).
> Trading cards: Pokémon, Magic: The Gathering, One Piece Card Game (127,797 cards, 126,535 priced, 930 sets, one value
> per finish, sealed products listed). Top 100 best sellers and new releases (last 90 days and next 6 months) for
> current consoles and for comics / manga / BD. REST, JSON, Bearer token, OpenAPI 3.1 specification. Paid access for
> businesses after review: <https://voxsoft.fr>.

## Couverture

| Univers | Identifiant | Références | Cotées |
|---|---|---|---|
| Jeux vidéo, rétro et récents | EAN-13 | 35 000 | Cote ; rétro en cartouche : jeu seul et complet en boîte |
| BD, mangas, comics | ISBN-13 | 140 000 | Plus de 137 000 (98 %) |
| Cartes Pokémon | nom, numéro, série | 21 532 | 21 476 |
| Cartes Magic: The Gathering | nom, numéro, série | 101 787 | 100 588 |
| Cartes One Piece Card Game | nom, numéro, code (`OP01-120`) | 4 478 | 4 471 |

Chiffres de décembre 2026. 2 300 000 données sont reçues et analysées chaque jour.

- **Jeux vidéo** : de la Master System à la Switch 2, cartouches et disques, éditions PAL et import.
- **BD, mangas, comics** : série, tome, auteurs, éditeur, avec la fiabilité et la tendance de chaque cote.
- **Cartes** : 930 séries, une cote par finition (normale, reverse, holo, 1re édition, foil…), 16 220 produits scellés dont 8 761 cotés.
  Pokémon du Set de Base (1999) à Règne Delta (2026), Magic de Limited Edition Alpha (1993) à Star Trek (2026), One
  Piece de OP-01 à OP-18 avec les Extra Boosters, les Premium Boosters et les decks de démarrage. Détail par jeu dans
  [Cartes](docs/cartes.md#couverture).
- **Listes** : top 100 et nouveautés pour PS5, PS4, Switch 2, Switch, Xbox Series X|S, et pour les BD, les mangas et
  les comics. Détail dans [Listes](docs/listes.md).

## Démarrage

```bash
composer require e5k1m0/voxsoft-api
```

```php
<?php

require_once 'vendor/autoload.php';

use Voxsoft\Client;

$client = new Client(getenv('VOXSOFT_API_KEY'));

// Jeu vidéo, par EAN
$game = $client->getByEan('0045496460402');
echo $game['title'];                            // "Super Mario Land - Nintendo Classics"
echo $game['buyback']['retrogaming']['loose'];  // 31 (EUR, jeu seul)
echo $game['buyback']['retrogaming']['cib'];    // 119 (EUR, complet en boîte)

// BD, manga ou comics, par ISBN : même méthode, `universe` vaut "book"
$book = $client->getByEan('978XXXXXXXXXX');
echo $book['book']['series'];                   // "Akira"
echo $book['buyback']['argus'];                 // 18 (EUR)

// Carte : recherche, puis fiche avec une cote par finition
$found = $client->searchCards('pikachu 58/102', 'pokemon');
$card  = $client->getCard($found['cards'][0]['id']);
foreach ($card['buyback']['quotes'] as $quote) {
    echo $quote['label'] . ' : ' . $quote['argus'] . " EUR\n";   // Normale : 6.4 EUR, 1re édition : 21.5 EUR
}

// Listes : les 100 meilleures ventes PS5 avec leur cote, les nouveautés manga avec leur ISBN (100 jetons chacune)
$top = $client->getGameTop('ps5');
$new = $client->getBookReleases('manga');
```

En HTTP :

```bash
curl -H "Authorization: Bearer $VOXSOFT_API_KEY" https://api.voxsoft.fr/v1/ean/0045496460402
curl -H "Authorization: Bearer $VOXSOFT_API_KEY" "https://api.voxsoft.fr/v1/cards/search?q=pikachu+58/102&game=pokemon"
curl -H "Authorization: Bearer $VOXSOFT_API_KEY" https://api.voxsoft.fr/v1/cards/513
curl -H "Authorization: Bearer $VOXSOFT_API_KEY" "https://api.voxsoft.fr/v1/games/top?platform=ps5"
```

Les valeurs des exemples sont des illustrations.

## Documentation

| Page | Contenu |
|---|---|
| [Conventions](docs/conventions.md) | Adresse, authentification, format, champs absents, dates, cache, versions |
| [Jetons et limites](docs/jetons-et-limites.md) | Coût de chaque route, limite par minute et crédit du mois, en-têtes de quota |
| [Erreurs](docs/erreurs.md) | Codes d'erreur et conduite à tenir |
| [Jeux vidéo](docs/jeux-video.md) | `GET /v1/ean/{code}` : tous les champs d'un jeu vidéo |
| [BD, mangas, comics](docs/bd-manga-comics.md) | `GET /v1/ean/{code}` : tous les champs d'un livre |
| [Cartes](docs/cartes.md) | Les 7 routes `/v1/cards` : recherche, fiche, cotes, jeux, blocs, séries |
| [Listes](docs/listes.md) | Consoles en vente, top 100 et nouveautés des jeux vidéo et des livres |
| [Client PHP](docs/client-php.md) | Méthodes, exceptions, exemples |
| [OpenAPI](openapi.yaml) | Spécification OpenAPI 3.1, pour générer un client ou importer l'API dans un outil |
| [Journal des versions](CHANGELOG.md) | Évolutions du format et du client |

## Routes

| Route (`GET`) | Description | Jetons |
|---|---|---|
| `/v1/ean/{code}` | Fiche et cote d'un jeu vidéo (EAN-13) ou d'un livre (ISBN-13) | 1 |
| `/v1/cards/search?q=` | Recherche d'une carte ou d'un scellé, sans cote | 1 par tranche de 10 résultats |
| `/v1/cards/{id}` | Fiche d'une carte, cote par finition | 1 |
| `/v1/cards/quotes?ids=` | Cotes de 1 à 50 cartes | 1 par carte |
| `/v1/cards/series/{id}` | Cartes d'une série, avec leur cote | 1 par carte |
| `/v1/cards/games` | Jeux couverts | 1 |
| `/v1/cards/blocs?game=` | Blocs d'un jeu | 1 |
| `/v1/cards/series?bloc=` | Séries d'un bloc | 1 |
| `/v1/platforms` | Consoles encore en vente | 1 |
| `/v1/games/top?platform=` | 100 jeux les plus vendus d'une console, avec leur cote | 100 |
| `/v1/games/releases` | Jeux sortis depuis 90 jours ou à sortir dans les 6 mois | 100 |
| `/v1/books/top?category=` | 100 BD, mangas ou comics les plus vendus, avec leur cote | 100 |
| `/v1/books/releases?category=` | BD, mangas ou comics sortis depuis 90 jours ou à sortir dans les 6 mois | 100 |

Une même référence ne compte qu'une fois par jour ; une liste se paie à chaque appel. Une erreur ne coûte rien. Le
crédit est mensuel, sans plafond par jour.

## Accès

L'API est réservée aux professionnels : boutiques d'occasion, boutiques de cartes, revendeurs en ligne, réseaux de
magasins, éditeurs de logiciels de caisse. Un assistant IA peut l'interroger pour le compte d'un client.

- Demande d'accès, après validation du projet : <https://voxsoft.fr/go/contact.php>
- Offres et crédits de jetons : <https://voxsoft.fr/content/api-tarifs.php>
- Conditions d'utilisation : <https://voxsoft.fr/go/cgu.php>

L'API n'est pas ouverte aux comparateurs de prix ni aux services qui redistribuent les données. Les données servent dans
vos outils et auprès de vos clients, pendant votre abonnement : les revendre, les mettre à disposition d'un tiers ou
entraîner un modèle avec n'est pas autorisé, et elles se suppriment à la fin de l'abonnement.

L'outil web VoxSoft se teste gratuitement (10 cotes par jour, sans carte bancaire). L'API n'a pas d'essai libre.

## Cardmarket

L'API de Cardmarket est réservée aux vendeurs professionnels de Cardmarket et n'accepte plus de nouvelles demandes
d'accès (décembre 2026). L'API VoxSoft répond au même besoin pour un professionnel : une cote en euros par carte et par
finition, en JSON. C'est une cote calculée sur plusieurs marchés, pas le relevé d'une seule place de marché.

## Liens

- [VoxSoft](https://voxsoft.fr)
- [Argus jeux vidéo](https://voxsoft.fr/content/argus.php)
- [Argus BD, manga, comics](https://voxsoft.fr/content/argus-bd.php)
- [Argus cartes Pokémon, Magic, One Piece](https://voxsoft.fr/content/argus-tcg.php)

## Licence

Client PHP sous licence MIT ([LICENSE](LICENSE)). Les données renvoyées par l'API restent soumises aux
conditions d'utilisation de VoxSoft.
