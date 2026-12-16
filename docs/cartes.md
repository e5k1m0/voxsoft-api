# Cartes à collectionner (TCG)

Référentiel et cote des cartes Pokémon, Magic: The Gathering et One Piece Card Game, et des produits scellés de ces
jeux (boosters, displays, ETB, coffrets…).

## Couverture

| Jeu | Code `game` | Cartes | Cartes cotées | Séries | De… à… |
|---|---|---|---|---|---|
| Pokémon | `pokemon` | 21 532 | 21 476 | 205 | Set de Base (1999) à Règne Delta (novembre 2026), promos Black Star, Kits du dresseur, McDonald's |
| Magic: The Gathering | `magic` | 101 787 | 100 588 | 665 | Limited Edition Alpha (1993) à Star Trek (novembre 2026) |
| One Piece Card Game | `one-piece` | 4 478 | 4 471 | 60 | OP-01 Romance Dawn à OP-18, Extra Boosters EB-01 à EB-05, Premium Boosters PRB-01 et PRB-02, decks de démarrage |

Chiffres du 16 décembre 2026 : 127 797 cartes, dont 126 535 cotées (99 %), et 16 220 produits scellés, dont 8 761 cotés. La liste à jour des jeux, blocs et séries est donnée par
l'API elle-même (`/v1/cards/games`, `/v1/cards/blocs`, `/v1/cards/series`). Yu-Gi-Oh! et Lorcana ne sont pas encore
couverts.

Une fiche par impression : une même carte réimprimée dans plusieurs séries a une fiche par série. Une cote par finition
(normale, reverse, holo, 1re édition, foil…). Pas de cote séparée par langue, par état ni pour les cartes gradées.

## Routes

| Route | Description | Coût |
|---|---|---|
| [`GET /v1/cards/search`](#recherche) | Trouver une carte ou un scellé (nom, numéro, code) | 1 jeton par tranche de 10 résultats |
| [`GET /v1/cards/{id}`](#fiche-dune-carte) | Fiche complète et cote par finition | 1 jeton |
| [`GET /v1/cards/quotes`](#cotes-dune-liste-de-cartes) | Cotes de 1 à 50 cartes | 1 jeton par carte |
| [`GET /v1/cards/games`](#jeux) | Jeux couverts | 1 jeton |
| [`GET /v1/cards/blocs`](#blocs) | Blocs d'un jeu | 1 jeton |
| [`GET /v1/cards/series`](#séries) | Séries d'un bloc ou d'un jeu | 1 jeton |
| [`GET /v1/cards/series/{id}`](#cartes-dune-série) | Cartes d'une série, avec leur cote | 1 jeton par carte |

Une même carte ne coûte qu'une fois par jour, quelle que soit la route qui la sert (voir
[Jetons et limites](jetons-et-limites.md)).

Dans les exemples, les cotes et les volumes sont des illustrations.

Deux parcours typiques :

- **Coter une carte qu'on a en main** : `search` (nom et numéro) → `{id}`.
- **Construire un référentiel** : `games` → `blocs` → `series` → `series/{id}`.

---

## Recherche

```
GET /v1/cards/search?q={texte}&game={jeu}&type={type}&limit={n}
```

| Paramètre | Obligatoire | Description |
|---|---|---|
| `q` | oui | Texte cherché, 2 à 100 caractères : nom français ou anglais, numéro, code imprimé. `pikachu 58/102`, `dracaufeu`, `OP01-120`, `ragavan` |
| `game` | non | `pokemon`, `magic` ou `one-piece` |
| `type` | non | `card` (cartes seulement), `sealed` (scellés seulement), ou un type de scellé : `booster`, `display`, `etb`, `coffret`, `deck`, `blister`, `tin`, `kit`, `lot`, `autre` |
| `limit` | non | Nombre de résultats, de 1 à 20. Par défaut : 20 |

La recherche tolère les fautes de frappe et comprend le nom suivi du numéro. Les résultats sont triés par pertinence.
**Ils ne portent pas de cote** : la recherche sert à trouver l'identifiant, la cote se demande ensuite.

```bash
curl -H "Authorization: Bearer VOTRE_CLÉ" "https://api.voxsoft.fr/v1/cards/search?q=pikachu+58/102&game=pokemon&limit=5"
```

```json
{
  "success": true,
  "universe": "card",
  "query": "pikachu 58/102",
  "count": 1,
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
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_5d2e8a17c03f9b41", "credits_used": 1, "credits_left": 4987 }
}
```

| Champ | Type | Description |
|---|---|---|
| `query` | string | Texte cherché, tel que reçu |
| `count` | integer | Nombre de résultats |
| `cards[]` | object[] | Résultats, au format [carte courte](#carte-courte) |

## Fiche d'une carte

```
GET /v1/cards/{id}
```

| Paramètre | Où | Description |
|---|---|---|
| `id` | chemin | Identifiant de la carte (champ `id` d'une recherche ou d'une série) |

La réponse porte un `ETag` (voir [Conventions](conventions.md#cache)).

```bash
curl -H "Authorization: Bearer VOTRE_CLÉ" https://api.voxsoft.fr/v1/cards/513
```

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
    "reliability": 72,
    "reliability_label": "Cote annuelle (4 mois)",
    "price_min": 6.4,
    "price_max": 21.5,
    "trend": -3,
    "date": "2026-12-13",
    "quotes": [
      { "finish": "normal", "label": "Normale", "argus": 6.4 },
      { "finish": "first_edition", "label": "1re édition", "argus": 21.5 }
    ]
  },
  "history": {
    "months": [
      { "m": "2026-10", "v": 6.9 },
      { "m": "2026-11", "v": 6.6 }
    ]
  },
  "meta": {
    "version": "v1",
    "source": "voxcard",
    "updated_at": "2026-12-13",
    "request_id": "req_a07f3c9e5b1d2486",
    "credits_used": 1,
    "credits_left": 4986
  }
}
```

Les valeurs de l'exemple sont des illustrations.

### Racine

| Champ | Type | Description |
|---|---|---|
| `success` | boolean | `true` |
| `universe` | string | `card` |
| `id` | integer | Identifiant de la carte |
| `title` | string | Nom de la carte (en français quand il existe) |
| `release_date` | string | Date de sortie de la série, `AAAA-MM-JJ` |

### `card`

| Champ | Type | Description |
|---|---|---|
| `card.game` | string | Nom du jeu : `Pokémon`, `Magic`, `One Piece` |
| `card.game_code` | string | Code du jeu : `pokemon`, `magic`, `one-piece` |
| `card.type` | string | `card` pour une carte, `sealed` pour un produit scellé |
| `card.sealed_type` | string | Scellé : `booster`, `display`, `etb`, `coffret`, `deck`, `blister`, `tin`, `kit`, `lot`, `autre` |
| `card.name_en` | string | Nom anglais |
| `card.series` | string | Série (extension) |
| `card.series_id` | integer | Identifiant de la série, pour `/v1/cards/series/{id}` |
| `card.series_code` | string | Code de la série (`base1`, `mh2`, `OP-01`) |
| `card.printed_code` | string | Code de série imprimé sur la carte (`BS`, `MEG`) |
| `card.bloc` | string | Bloc (`Base`, `Écarlate et Violet`, une année pour Magic, `Boosters` pour One Piece) |
| `card.number` | string | Numéro de la carte dans la série |
| `card.number_label` | string | Numéro tel qu'il est imprimé (`58/102`, `OP01-120`) |
| `card.rarity` | string | Rareté |
| `card.variant` | string | Version particulière de l'impression : `Parallèle`, `Illustration alternative`, `Full Art`, `Réimpression`, `SP`, `Manga`… Absent pour une impression normale |
| `card.finishes` | string[] | Finitions qui existent pour cette impression (voir [finitions](#finitions)) |
| `card.illustrator` | string | Illustrateur |

### `images`

| Champ | Type | Description |
|---|---|---|
| `images.small` | string | Image basse définition |
| `images.large` | string | Image haute définition |

### `buyback` : la cote

Absent quand la carte n'a pas de cote.

| Champ | Type | Description |
|---|---|---|
| `buyback.currency` | string | `EUR` |
| `buyback.argus` | number | Cote de la finition principale, en euros |
| `buyback.finish` | string | Finition principale : `normal` (ou `nonfoil` pour Magic) quand elle est cotée, sinon la moins chère |
| `buyback.quotes[]` | object[] | Une cote par finition cotée |
| `buyback.quotes[].finish` | string | Code de la finition |
| `buyback.quotes[].label` | string | Libellé de la finition (`Normale`, `Reverse`, `Holo`, `1re édition`, `Non foil`, `Foil`, `Etched`) |
| `buyback.quotes[].argus` | number | Cote de la finition, en euros |
| `buyback.price_min` | number | La plus basse des cotes de `quotes` |
| `buyback.price_max` | number | La plus haute des cotes de `quotes` |
| `buyback.firm` | integer | `1` : cote établie (vérifiée, ou calculée sur plusieurs mois). `0` : cote provisoire |
| `buyback.reliability` | integer | Fiabilité de la cote principale, de 0 à 100 (voir ci-dessous) |
| `buyback.reliability_label` | string | La fiabilité en clair |
| `buyback.trend` | number | Évolution récente de la cote, en % (`-3` : en baisse de 3 %). Absent si nulle ou inconnue |
| `buyback.date` | string | Date de calcul de la cote, `AAAA-MM-JJ` |

Fiabilité :

| `reliability` | `firm` | Signification |
|---|---|---|
| 100 | 1 | Cote vérifiée |
| 60 à 100 | 1 | Cote annuelle : 60, plus 3 points par mois de données |
| 50 | 0 | Cote du mois dernier |
| 10 à 40 | 0 | Cote provisoire : 10, plus 2 points par jour de relevés |

La cote est calculée sur plusieurs marchés. C'est une valeur de marché, pas un prix de rachat : à vous d'y appliquer votre
taux de reprise.

### `history`

| Champ | Type | Description |
|---|---|---|
| `history.months[]` | object[] | Cote médiane de la finition principale, mois par mois, sur 24 mois au plus, du plus ancien au plus récent |
| `history.months[].m` | string | Mois, `AAAA-MM` |
| `history.months[].v` | number | Cote médiane du mois, en euros |

Attention : le format des points d'historique des cartes (`m`, `v`) diffère de celui des jeux vidéo et des livres
(`period`, `median_buyback`).

### `meta`

Voir [Conventions](conventions.md#bloc-meta). `meta.source` vaut `voxcard` ; `meta.updated_at` est la date de la cote.

## Cotes d'une liste de cartes

```
GET /v1/cards/quotes?ids={id},{id},…
```

| Paramètre | Obligatoire | Description |
|---|---|---|
| `ids` | oui | De 1 à 50 identifiants de cartes, séparés par des virgules. Les doublons sont ignorés |

Pour coter un lot ou un classeur sans demander chaque fiche.

```json
{
  "success": true,
  "universe": "card",
  "count": 2,
  "quotes": [
    {
      "id": 513,
      "currency": "EUR",
      "argus": 6.4,
      "finish": "normal",
      "quotes": [
        { "finish": "normal", "label": "Normale", "argus": 6.4 },
        { "finish": "first_edition", "label": "1re édition", "argus": 21.5 }
      ]
    },
    { "id": 99871 }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_…", "credits_used": 2, "credits_left": 4984 }
}
```

| Champ | Type | Description |
|---|---|---|
| `count` | integer | Nombre de cartes renvoyées |
| `quotes[].id` | integer | Identifiant de la carte |
| `quotes[].currency` | string | `EUR` |
| `quotes[].argus` | number | Cote de la finition principale |
| `quotes[].finish` | string | Finition principale |
| `quotes[].quotes[]` | object[] | Une cote par finition : `finish`, `label`, `argus` (comme dans la fiche) |

Une carte sans cote n'a que son `id`. Elle est décomptée comme les autres.

## Jeux

```
GET /v1/cards/games
```

```json
{
  "success": true,
  "universe": "card",
  "games": [
    { "code": "pokemon", "name": "Pokémon", "blocs": 19, "series": 205, "cards": 31686 },
    { "code": "magic", "name": "Magic", "blocs": 35, "series": 665, "cards": 106984 },
    { "code": "one-piece", "name": "One Piece", "blocs": 4, "series": 60, "cards": 5327 }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_…", "credits_used": 1, "credits_left": 4983 }
}
```

| Champ | Type | Description |
|---|---|---|
| `games[].code` | string | Code du jeu, à passer dans `game` |
| `games[].name` | string | Nom du jeu |
| `games[].blocs` | integer | Nombre de blocs |
| `games[].series` | integer | Nombre de séries |
| `games[].cards` | integer | Nombre de références |

## Blocs

```
GET /v1/cards/blocs?game={jeu}
```

| Paramètre | Obligatoire | Description |
|---|---|---|
| `game` | oui | `pokemon`, `magic` ou `one-piece` |

Un bloc regroupe des séries : une génération pour Pokémon (`Écarlate et Violet`), une année pour Magic, un type de
produit pour One Piece (`Boosters`, `Extra Boosters`).

```json
{
  "success": true,
  "universe": "card",
  "game": "pokemon",
  "blocs": [
    { "id": 12, "name": "Écarlate et Violet", "name_en": "Scarlet & Violet", "code": "sv", "first_release": "2023-03-31", "last_release": "2025-07-17", "series": 19, "cards": 3480 }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_…", "credits_used": 1, "credits_left": 4982 }
}
```

| Champ | Type | Description |
|---|---|---|
| `blocs[].id` | integer | Identifiant du bloc, à passer dans `/v1/cards/series?bloc=` |
| `blocs[].name` | string | Nom |
| `blocs[].name_en` | string | Nom anglais |
| `blocs[].code` | string | Code du bloc |
| `blocs[].first_release` | string | Sortie de la première série du bloc |
| `blocs[].last_release` | string | Sortie de la dernière série du bloc |
| `blocs[].series` | integer | Nombre de séries |
| `blocs[].cards` | integer | Nombre de références |

## Séries

```
GET /v1/cards/series?bloc={id}
GET /v1/cards/series?game={jeu}
```

| Paramètre | Obligatoire | Description |
|---|---|---|
| `bloc` | l'un des deux | Identifiant du bloc |
| `game` | l'un des deux | Toutes les séries d'un jeu |

```json
{
  "success": true,
  "universe": "card",
  "series": [
    { "id": 2, "name": "Set de Base", "name_en": "Base Set", "code": "base1", "printed_code": "BS", "bloc": "Base", "release_date": "1999-01-09", "cards": 102 }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_…", "credits_used": 1, "credits_left": 4981 }
}
```

| Champ | Type | Description |
|---|---|---|
| `series[].id` | integer | Identifiant de la série, pour `/v1/cards/series/{id}` |
| `series[].name` | string | Nom |
| `series[].name_en` | string | Nom anglais |
| `series[].code` | string | Code de la série |
| `series[].printed_code` | string | Code imprimé sur les cartes |
| `series[].bloc` | string | Bloc |
| `series[].release_date` | string | Date de sortie, `AAAA-MM-JJ` |
| `series[].cards` | integer | Nombre de références |

## Cartes d'une série

```
GET /v1/cards/series/{id}
```

Toutes les cartes d'une série, dans l'ordre de la série, chacune avec la cote de sa finition principale. Coût : 1 jeton
par carte, une série de 102 cartes coûte 102 jetons (une carte déjà servie dans la journée ne compte pas). Vérifiez votre
crédit avant d'appeler une grande série Magic : si le crédit ne couvre pas la série entière, l'appel est refusé en
`429` sans rien décompter.

```json
{
  "success": true,
  "universe": "card",
  "series_id": 2,
  "count": 102,
  "cards": [
    { "id": 456, "title": "Alakazam", "name_en": "Alakazam", "game": "pokemon", "type": "card", "series": "Set de Base", "number_label": "1/102", "rarity": "Rare", "image": "https://…", "argus": 24.9, "finish": "holo" }
  ],
  "meta": { "version": "v1", "source": "voxcard", "request_id": "req_…", "credits_used": 102, "credits_left": 4879 }
}
```

| Champ | Type | Description |
|---|---|---|
| `series_id` | integer | Identifiant de la série |
| `count` | integer | Nombre de cartes |
| `cards[]` | object[] | [Cartes courtes](#carte-courte), avec en plus `argus` et `finish` quand la carte est cotée |

---

## Objets communs

### Carte courte

Format des cartes dans une recherche ou une série.

| Champ | Type | Description |
|---|---|---|
| `id` | integer | Identifiant, pour `/v1/cards/{id}` |
| `title` | string | Nom de la carte |
| `name_en` | string | Nom anglais |
| `game` | string | Code du jeu : `pokemon`, `magic`, `one-piece` |
| `type` | string | `card` ou `sealed` |
| `sealed_type` | string | Type de scellé |
| `series` | string | Série |
| `number_label` | string | Numéro imprimé |
| `rarity` | string | Rareté |
| `variant` | string | Version particulière (`Parallèle`, `Illustration alternative`…) |
| `image` | string | Image basse définition |
| `argus` | number | Séries seulement : cote de la finition principale |
| `finish` | string | Séries seulement : finition principale |

### Finitions

| Code | Libellé | Jeu |
|---|---|---|
| `normal` | Normale | Pokémon, One Piece |
| `reverse` | Reverse | Pokémon |
| `holo` | Holo | Pokémon |
| `first_edition` | 1re édition | Pokémon |
| `nonfoil` | Non foil | Magic |
| `foil` | Foil | Magic |
| `etched` | Etched | Magic |

## Erreurs

| HTTP | `error` | Cas |
|---|---|---|
| 400 | `invalid_query` | `q` absent ou hors de 2 à 100 caractères |
| 400 | `invalid_game` | `game` inconnu, ou absent sur `/blocs` et `/series` sans `bloc` |
| 400 | `invalid_type` | `type` inconnu |
| 400 | `invalid_ids`, `too_many_ids` | `ids` vide, mal formé, ou plus de 50 identifiants |
| 400 | `invalid_route` | Route inconnue sous `/v1/cards` |
| 404 | `not_found` | Carte, série ou bloc inconnus |
| 405 | `method_not_allowed` | Méthode autre que `GET` |

Liste complète : [Erreurs](erreurs.md).
