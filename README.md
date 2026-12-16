# API VoxSoft — cote et fiche produit des jeux vidéo, BD · manga · comics et cartes à collectionner (TCG)

[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-8892BF.svg)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Packagist](https://img.shields.io/badge/packagist-e5k1m0%2Fvoxsoft--api-orange)](https://packagist.org/packages/e5k1m0/voxsoft-api)

**L'API VoxSoft renvoie la fiche complète d'un produit culturel d'occasion et sa cote en euros.**
Elle couvre trois univers :

- les **jeux vidéo**, du rétro aux consoles actuelles, par code-barres (EAN) ;
- les **BD, mangas et comics**, par ISBN ;
- les **cartes à collectionner (TCG)** : Pokémon, Magic: The Gathering, One Piece Card Game, par nom, numéro ou série,
  avec une cote par finition, boosters et displays compris.

Elle s'adresse aux professionnels : boutiques d'occasion, boutiques de cartes, revendeurs en ligne, réseaux de
magasins, éditeurs de logiciels de caisse.

Ce dépôt contient le client PHP officiel et la documentation de l'API.

> **In English.** VoxSoft is a French B2B pricing API for second-hand cultural products, with values in EUR.
> **Video game price API**: send an EAN-13, get the product record and its resale value (retro to current gen, loose
> and complete-in-box prices). **Comics and manga price API**: same endpoint with an ISBN-13.
> **TCG price API** (Pokémon TCG, Magic: The Gathering, One Piece Card Game): search a card by name, number or set,
> get its market value per finish (normal, reverse, holo, foil…), reliability score and price history; sealed products
> (boosters, displays, ETB) included. If you are looking for a **Cardmarket API alternative** or a card price API in
> euros for the French market, this is what the card endpoints are for. JSON, Bearer authentication, monthly credits.
> Paid access for businesses, after project review: <https://voxsoft.fr>.

---

## Ce que fait l'API

| Vous cherchez… | L'API VoxSoft renvoie |
|---|---|
| **Une API de cote des jeux vidéo** (argus jeux vidéo par EAN) | La cote d'occasion en euros, la cote rétro *loose* (jeu seul) et *complet en boîte*, l'historique mensuel |
| **Une API de prix des jeux vidéo d'occasion** | Les offres relevées chez les marchands en ligne, avec le lien et le meilleur prix |
| **Une base de données de jeux vidéo par code-barres** | Titre, plateforme, région, genre, sous-genre, franchise, éditeur, développeur, PEGI, date de sortie, jaquette, captures, bandes-annonces |
| **Une API de cote BD, manga, comics** (argus BD par ISBN) | La cote d'occasion en euros, sa fiabilité, la tendance sur un an, l'historique mensuel |
| **Une base de données BD / manga par ISBN** | Titre, série, tome, auteurs, éditeur, format, catégorie (BD, manga, comics), couverture |
| **Une API TCG** (API prix carte Pokémon, Magic, One Piece) | La cote en euros de chaque carte, **une par finition** (normale, reverse, holo, 1re édition, foil…), sa fiabilité, sa fourchette, sa tendance |
| **Une API de cote des cartes Pokémon** | Recherche par nom français ou anglais, par numéro (« 58/102 ») ou par série ; fiche, rareté, illustrateur, image |
| **Une API de prix Magic (MTG) en euros** | Cote foil et non foil, par édition et numéro de collection |
| **Une API One Piece Card Game** | Cote par carte et par version (parallèle, alternative), codes de série (OP01, ST-01…) |
| **Le prix des boosters, displays et ETB** | Les produits scellés sont dans le même catalogue (`type` : `sealed`) |
| **Une alternative à l'API Cardmarket** | Une API de cote ouverte aux professionnels sur demande, en euros, pour le marché français |
| **Un indicateur de demande** | `popularity` : `top`, `high`, `medium`, `low`, pour savoir ce qui se revend vite (jeux vidéo, livres) |

En chiffres : 35 000 jeux vidéo, 140 000 BD, mangas et comics, 128 000 cartes à collectionner (Pokémon, Magic,
One Piece) ; plus de 240 000 prix relevés chaque jour.

### Pour qui

- **Boutiques d'occasion et réseaux** : afficher la cote au comptoir, calculer un prix de rachat.
- **Boutiques de cartes** : coter un classeur ou un lot, tenir les prix de la vitrine à jour.
- **Revendeurs en ligne** : créer des fiches produit propres à partir d'un code-barres, suivre le prix du marché.
- **Éditeurs de logiciels de caisse** : ajouter la fiche et la cote à leur logiciel sans construire de catalogue.
- **Assistants et automatisations** : l'interrogation à la demande par un assistant IA du client est autorisée.

L'API n'est pas ouverte aux comparateurs de prix ni aux services qui redistribuent les données.

---

## Accès

- **Accès réservé aux professionnels**, ouvert après validation du projet : [demander un accès](https://voxsoft.fr/go/contact.php).
- **Crédit mensuel de jetons** selon l'offre souscrite, affiché dans votre espace et renvoyé dans chaque réponse (voir le
  [barème](#jetons)). Les offres et leurs limites : <https://voxsoft.fr/content/api-tarifs.php>.
- Conditions d'utilisation : <https://voxsoft.fr/go/cgu.php>.

---

## Installation

```bash
composer require e5k1m0/voxsoft-api
```

Pré-requis : PHP 7.4 ou plus, extensions `curl` et `json`.

## Démarrage rapide

```php
<?php

require_once 'vendor/autoload.php';

use Voxsoft\Client;

$client = new Client('VOTRE_CLÉ_API');

// Un jeu vidéo, par son EAN
$game = $client->getByEan('0045496460402');
echo $game['title'];                            // "Super Mario Land - Nintendo Classics"
echo $game['buyback']['argus'];                 // 119 (EUR, complet en boîte)
echo $game['buyback']['retrogaming']['loose'];  // 31 (EUR, jeu seul)

// Une BD, un manga ou un comics, par son ISBN : même méthode
$book = $client->getByEan('978XXXXXXXXXX');
echo $book['universe'];                         // "book"
echo $book['book']['series'];                   // "Akira"
echo $book['buyback']['argus'];                 // 18 (EUR)

// Une carte à collectionner : on cherche, puis on demande la fiche
$found = $client->searchCards('pikachu 58/102', 'pokemon');
$card  = $client->getCard($found['cards'][0]['id']);
echo $card['title'];                            // "Pikachu"
echo $card['card']['series'];                   // "Set de Base"
foreach ($card['buyback']['quotes'] as $quote) {
    echo $quote['label'] . ' : ' . $quote['argus'] . " EUR\n";   // une cote par finition
}
```

Sans le client PHP :

```bash
curl -H "Authorization: Bearer VOTRE_CLÉ" "https://api.voxsoft.fr/v1/ean/0045496460402"
curl -H "Authorization: Bearer VOTRE_CLÉ" "https://api.voxsoft.fr/v1/cards/search?q=pikachu+58/102&game=pokemon"
curl -H "Authorization: Bearer VOTRE_CLÉ" "https://api.voxsoft.fr/v1/cards/513"
```

---

## Référence

| Route (`GET`) | Client PHP | Description | Jetons |
|---|---|---|---|
| `/v1/ean/{code}` | `getByEan()` | Fiche et cote d'un jeu vidéo (EAN-13) ou d'une BD, d'un manga, d'un comics (ISBN-13) | 1 |
| `/v1/cards/search?q=` | `searchCards()` | Recherche d'une carte ou d'un produit scellé, sans cote : nom, numéro, code de série. Filtres `game`, `type`, `limit` (20 au plus) | 1 pour 10 résultats |
| `/v1/cards/{id}` | `getCard()` | Fiche d'une carte : cote par finition, fiabilité, fourchette, historique | 1 |
| `/v1/cards/quotes?ids=` | `getCardQuotes()` | Cotes d'une liste de cartes, une par finition (50 identifiants au plus) | 1 par carte |
| `/v1/cards/series/{id}` | `getSeriesCards()` | Les cartes d'une série, dans l'ordre, avec leur cote | 1 par carte |
| `/v1/cards/games` | `getCardGames()` | Les jeux couverts, avec leurs volumes | 1 |
| `/v1/cards/blocs?game=` | `getCardBlocs()` | Les blocs d'un jeu | 1 |
| `/v1/cards/series?bloc=` | `getCardSeries()` | Les séries d'un bloc | 1 |

- **Adresse de base** : `https://api.voxsoft.fr`
- **Authentification** : en-tête `Authorization: Bearer VOTRE_CLÉ`
- **Format** : JSON, UTF-8. Un champ inconnu est absent de la réponse (jamais `null`).
- **Cache** : les fiches portent un `ETag` ; renvoyez-le dans `If-None-Match` pour recevoir un `304` sans corps.
- Le champ `universe` dit ce que vous avez reçu : `videogame`, `book` ou `card`.
- `game` : `pokemon`, `magic`, `one-piece`. `type` : `card`, `sealed`, ou un type de scellé (`booster`, `display`,
  `etb`, `coffret`, `deck`, `blister`, `tin`).

### Jetons

Chaque abonnement donne un **crédit mensuel de jetons**, remis à zéro le 1er du mois, et un plafond par jour,
remis à zéro à minuit (heure de Paris).

- **1 jeton = 1 référence délivrée avec sa cote** : un EAN, une carte (fiche, cote, ou carte d'une série : une série
  de 102 cartes coûte 102 jetons).
- **Une même référence ne compte qu'une fois par jour** : la redemander le jour même ne coûte rien.
- Une recherche de cartes coûte 1 jeton par tranche de 10 résultats ; les jeux, blocs et séries, 1 jeton.
- **Une erreur ne coûte rien** : référence inconnue (`404`), requête incorrecte (`400`).
- `meta.credits_used` donne le coût de la réponse, `meta.credits_left` le crédit restant ; les en-têtes
  `X-RateLimit-Remaining-Day` et `X-RateLimit-Remaining-Month` aussi.
- Si le crédit ne couvre pas l'appel, il est refusé (`429`, avec `credits_needed` et `credits_left`) et rien n'est décompté.

### Réponse : jeu vidéo

```json
{
  "success": true,
  "universe": "videogame",
  "ean": "0045496460402",
  "title": "Super Mario Land - Nintendo Classics",
  "release_date": "1990-09-28",
  "popularity": { "level": "high", "label": "Demande forte" },
  "platform": { "code": "gameboy", "label": "Game Boy", "brand": "Nintendo", "support": "cartridge" },
  "game": {
    "region": "PAL",
    "is_import": 0,
    "genre": "Plates-formes",
    "sub_genre": "Plates-formes 2D",
    "franchise": "Super Mario",
    "modes": ["Solo"],
    "publisher": "Nintendo",
    "developer": "Nintendo R&D1",
    "pegi": 3
  },
  "buyback": {
    "currency": "EUR",
    "argus": 119,
    "source": "argus",
    "is_retrogaming": 1,
    "retrogaming": { "support": "cartridge", "loose": 31, "cib": 119 }
  },
  "marketplaces": {
    "offers": [
      { "marketplace": "amazon", "link": "https://www.amazon.fr/dp/B00004TMG4", "price": 50.86, "shipping": 2.99, "total": 53.85 }
    ],
    "best": { "marketplace": "amazon", "total": 53.85 }
  },
  "images": { "cover": "https://…", "platform": "https://…", "screenshots": [ { "url": "https://…", "thumb": "https://…" } ] },
  "videos": [ { "source": "youtube", "embed_url": "https://www.youtube.com/embed/…" } ],
  "history": {
    "months": [
      { "period": "Octobre 24", "median_buyback": 28 },
      { "period": "Novembre 24", "median_buyback": 31 }
    ]
  },
  "meta": { "version": "v1", "cache_ttl_seconds": 86400, "request_id": "req_xxx", "credits_used": 1 }
}
```

| Champ | Description |
|---|---|
| `buyback.argus` | Cote d'occasion en euros (complet en boîte pour le rétro) |
| `buyback.retrogaming.loose` / `.cib` | Cote du jeu seul / complet en boîte |
| `popularity.level` | `top`, `high`, `medium`, `low` : ventes en ligne et intérêt des collectionneurs |
| `marketplaces.offers` | Offres relevées chez les marchands, avec lien ; `best` = la moins chère |
| `history.months` | Cote médiane mois par mois |
| `release_date` | `AAAA-MM-JJ`, `AAAA-MM` ou `AAAA` selon la précision connue |

Captures, bandes-annonces, éditeur, développeur et PEGI manquent pour une partie du catalogue, surtout le rétro.

### Réponse : BD, manga, comics

```json
{
  "success": true,
  "universe": "book",
  "title": "Akira - Tome 1",
  "release_date": "1990-03-01",
  "popularity": { "level": "top", "label": "Top ventes" },
  "book": {
    "category": "Manga",
    "authors": "Katsuhiro Otomo",
    "publisher": "Glénat",
    "series": "Akira",
    "volume": 1,
    "format": "Broché",
    "editions": 3
  },
  "buyback": {
    "currency": "EUR",
    "argus": 18,
    "scope": "edition",
    "reliability": 2,
    "reliability_label": "Le prix oscille autour de la cote.",
    "trend_year": 6
  },
  "images": { "cover": "https://…" },
  "history": { "months": [ { "period": "Novembre 25", "median_buyback": 17.5 } ] },
  "meta": { "version": "v1", "cache_ttl_seconds": 86400, "request_id": "req_xxx", "credits_used": 1 }
}
```

Les valeurs de cet exemple sont des illustrations. `scope` vaut `cheapest_edition` quand l'édition demandée n'a pas de
cote et que celle de l'édition la moins chère est renvoyée.

### Réponse : carte à collectionner (fiche)

`GET /v1/cards/513`

```json
{
  "success": true,
  "universe": "card",
  "id": 513,
  "title": "Pikachu",
  "release_date": "1999-01-09",
  "card": {
    "game": "Pokémon",
    "game_code": "pokemon",
    "type": "card",
    "name_en": "Pikachu",
    "series": "Set de Base",
    "series_id": 2,
    "series_code": "base1",
    "printed_code": "BS",
    "bloc": "Base",
    "number": "58",
    "number_label": "58/102",
    "rarity": "Commune",
    "finishes": ["normal", "first_edition"],
    "illustrator": "Mitsuhiro Arita"
  },
  "images": { "small": "https://…", "large": "https://…" },
  "buyback": {
    "currency": "EUR",
    "argus": 6.4,
    "finish": "normal",
    "firm": 1,
    "reliability": 82,
    "reliability_label": "…",
    "price_min": 5.1,
    "price_max": 8.2,
    "trend": -3,
    "trend_year": 12,
    "date": "2026-12-16",
    "quotes": [
      { "finish": "normal", "label": "Normale", "argus": 6.4 },
      { "finish": "first_edition", "label": "1re édition", "argus": 21.5 }
    ]
  },
  "history": { "months": [ "…" ] },
  "meta": { "version": "v1", "source": "voxcard", "updated_at": "2026-12-16", "request_id": "req_xxx", "credits_used": 1 }
}
```

| Champ | Description |
|---|---|
| `buyback.quotes` | La cote en euros de chaque finition : `normal`, `reverse`, `holo`, `first_edition` (Pokémon), `nonfoil`, `foil`, `etched` (Magic) |
| `buyback.argus` / `.finish` | La cote de la finition principale de la carte |
| `buyback.reliability` | Fiabilité de 0 à 100 ; `firm` vaut 0 tant que la cote est provisoire (peu de relevés), `reliability_label` le dit en clair |
| `buyback.price_min` / `.price_max` | Fourchette des prix relevés |
| `buyback.trend` / `.trend_year` | Évolution récente et sur un an |
| `card.type` | `card`, ou `sealed` pour un produit scellé (`sealed_type` : `booster`, `display`, `etb`…) |
| `card.number_label` | Le numéro tel qu'il est imprimé sur la carte (« 58/102 ») |

La cote est donnée par impression et par finition ; il n'y a pas de cote séparée par langue ni par état. Elle est
calculée à partir de relevés de marché ; une carte sans cote n'a pas de bloc `buyback`. Les valeurs de cet exemple sont des illustrations.

### Réponse : liste de cartes (recherche, série)

`GET /v1/cards/search?q=pikachu+58/102&game=pokemon`

```json
{
  "success": true,
  "universe": "card",
  "query": "pikachu 58/102",
  "count": 2,
  "cards": [
    {
      "id": 513,
      "title": "Pikachu",
      "name_en": "Pikachu",
      "game": "pokemon",
      "type": "card",
      "series": "Set de Base",
      "number_label": "58/102",
      "rarity": "Commune",
      "image": "https://…"
    }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_xxx", "credits_used": 1, "credits_left": 4987 }
}
```

La recherche tolère les fautes de frappe et comprend « nom + numéro ». Elle ne donne pas de cote : elle sert à trouver
la carte. La cote est sur `/v1/cards/{id}` (toutes les finitions) ou `/v1/cards/quotes?ids=` ; une série
(`/v1/cards/series/{id}`) donne la cote de chaque carte.

### Erreurs

| HTTP | `error` | Cas |
|---|---|---|
| 400 | `invalid_ean` | Le code n'a pas 13 chiffres |
| 400 | `invalid_query`, `invalid_game`, `invalid_type`, `invalid_ids`, `too_many_ids`, `invalid_route` | Paramètre ou route incorrects (cartes) |
| 401 | `unauthorized` | Clé absente, invalide ou suspendue ; abonnement terminé |
| 404 | `not_found` | Code, carte ou série inconnus du catalogue |
| 429 | `rate_limited` | Plafond atteint : le message précise `(minute)`, `(day)` ou `(month)` ; quand le crédit ne couvre pas l'appel, `credits_needed` et `credits_left` ; à la minute, en-tête `Retry-After` |
| 502 | `upstream_error` | Erreur temporaire, à retenter |

En-têtes de quota sur chaque réponse : `X-RateLimit-Limit-Minute`, `X-RateLimit-Remaining-Minute`,
`X-RateLimit-Reset-Minute`, et les mêmes en `-Day` et `-Month`.

Le client PHP lève `Voxsoft\ApiException` (erreur renvoyée par l'API : `getHttpCode()`, `getErrorCode()`),
`InvalidArgumentException` (clé vide, code invalide) et `RuntimeException` (réseau).

---

## Questions fréquentes

**Existe-t-il une API pour connaître la cote d'un jeu vidéo d'occasion en France ?**
Oui, c'est l'objet de cette API : un EAN en entrée, la cote en euros en sortie, avec le détail rétro (jeu seul, complet).

**Peut-on obtenir la fiche d'un manga ou d'une BD à partir de son ISBN ?**
Oui, par la même route : série, tome, auteurs, éditeur, format, couverture et cote d'occasion.

**Existe-t-il une API pour le prix des cartes Pokémon, Magic ou One Piece en euros ?**
Oui : les routes `/v1/cards` donnent la cote de 128 000 cartes, une par finition, avec la recherche par nom, numéro ou
série, et les produits scellés (boosters, displays, ETB).

**Existe-t-il une alternative à l'API Cardmarket ?**
L'API de Cardmarket est réservée à ses vendeurs professionnels et n'accepte plus de nouvelles demandes d'accès
(état en décembre 2026). L'API VoxSoft répond au même besoin pour un professionnel français : une cote en euros par
carte et par finition, en JSON. C'est une cote calculée sur plusieurs marchés, pas le relevé d'une place de marché.

**Peut-on identifier une carte à partir de son numéro ?**
Oui : `searchCards('pikachu 58/102')` cherche le nom et le numéro ensemble. Le code imprimé sur la carte fonctionne
aussi (« OP01-120 »).

**Y a-t-il un essai gratuit ?**
L'outil web se teste gratuitement (10 cotes par jour, sans carte bancaire). L'API est réservée aux abonnés, après
validation du projet.

**Puis-je conserver ou redistribuer les données ?**
Vous pouvez les afficher dans vos outils et à vos clients, fiche par fiche. Constituer une base, la revendre ou
entraîner un modèle avec ces données n'est pas autorisé : voir les [conditions d'utilisation](https://voxsoft.fr/go/cgu.php).

---

## À propos

[VoxSoft](https://voxsoft.fr) fournit la data B2B des produits culturels : pour chaque EAN, ISBN ou carte, la fiche
complète et la cote. L'éditeur est aussi marchand : ces données font tourner sa propre activité de rachat et de
revente, tous les jours.

- [Argus jeux vidéo](https://voxsoft.fr/content/argus.php)
- [Argus BD, manga, comics](https://voxsoft.fr/content/argus-bd.php)
- [Argus TCG : cartes Pokémon, Magic, One Piece](https://voxsoft.fr/content/argus-tcg.php)
- [API : fiche, popularité, cote](https://voxsoft.fr/content/catalogue-jeux-video-bd.php)

## Licence

Client PHP sous licence MIT (voir [LICENSE](LICENSE)). Les données renvoyées par l'API restent soumises aux conditions
d'utilisation de VoxSoft.
