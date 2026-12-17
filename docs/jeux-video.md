# Jeux vidéo

Fiche produit et cote d'occasion d'un jeu vidéo, rétro ou récent, à partir de son code-barres.

```
GET /v1/ean/{code}
```

| Paramètre | Où | Description |
|---|---|---|
| `code` | chemin | EAN-13 du jeu : 13 chiffres. Un UPC à 12 chiffres se complète d'un `0` en tête |

Les 100 meilleures ventes et les nouveautés des consoles en vente, avec leur EAN, sont dans [Listes](listes.md).

Coût : 1 jeton, une seule fois par jour pour un même code. La même route sert les livres : un code qui commence par
`978` ou `979` est d'abord cherché dans le catalogue BD, manga, comics (voir [BD, mangas, comics](bd-manga-comics.md)).
Le champ `universe` vaut `videogame` pour un jeu.

Couverture : 35 000 jeux sortis en France, de la Master System à la Switch 2, consoles de salon et portables,
cartouches et disques, éditions PAL et import.

## Exemple

```bash
curl -H "Authorization: Bearer VOTRE_CLÉ" https://api.voxsoft.fr/v1/ean/0045496460402
```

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
  "identifiers": { "asin": "B00004TMG4" },
  "buyback": {
    "currency": "EUR",
    "argus": 31,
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
  "images": {
    "cover": "https://…/0045496460402.jpg",
    "platform": "https://…/gameboy.png",
    "screenshots": [ { "url": "https://…", "thumb": "https://…" } ]
  },
  "videos": [ { "source": "youtube", "embed_url": "https://www.youtube.com/embed/…" } ],
  "history": {
    "months": [
      { "period": "Octobre 24", "median_buyback": 28 },
      { "period": "Novembre 24", "median_buyback": 31 }
    ]
  },
  "meta": {
    "version": "v1",
    "updated_at": "2026-12-16T05:12:00+00:00",
    "cache_ttl_seconds": 86400,
    "request_id": "req_3f9a1c2b7d4e",
    "credits_used": 1,
    "credits_left": 4987
  }
}
```

Les valeurs de l'exemple sont des illustrations.

## Champs

Tout champ inconnu est absent (voir [Conventions](conventions.md#champs-absents)).

### Racine

| Champ | Type | Description |
|---|---|---|
| `success` | boolean | `true` |
| `universe` | string | `videogame` |
| `ean` | string | EAN-13 du jeu |
| `title` | string | Titre de l'édition, tel qu'il figure au catalogue |
| `release_date` | string | Date de sortie : `AAAA-MM-JJ`, `AAAA-MM` ou `AAAA` |
| `popularity` | object | Palier de demande, voir [Conventions](conventions.md#popularité) |

### `platform`

| Champ | Type | Description |
|---|---|---|
| `platform.code` | string | Code stable de la plateforme (`gameboy`) |
| `platform.label` | string | Nom de la plateforme (`Game Boy`) |
| `platform.brand` | string | Constructeur (`Nintendo`) |
| `platform.support` | string | `cartridge` ou `cd` ; présent pour les plateformes rétro |

### `game`

| Champ | Type | Description |
|---|---|---|
| `game.region` | string | `PAL`, `NTSC`, `NTSC-J` ou `NTSC-U` |
| `game.is_import` | integer | `1` pour une édition d'import, sinon `0` |
| `game.genre` | string | Genre (`Plates-formes`) |
| `game.sub_genre` | string | Sous-genre (`Plates-formes 2D`) |
| `game.franchise` | string | Licence ou franchise (`Super Mario`) |
| `game.tags` | string[] | Mots-clés du jeu |
| `game.modes` | string[] | Modes de jeu (`Solo`) |
| `game.universes` | string[] | Univers du jeu |
| `game.perspective` | string | Point de vue de la caméra |
| `game.publisher` | string | Éditeur |
| `game.developer` | string | Studio de développement |
| `game.pegi` | integer | Classification PEGI (3, 7, 12, 16, 18) |

### `identifiers`

| Champ | Type | Description |
|---|---|---|
| `identifiers.asin` | string | ASIN Amazon (10 caractères) |
| `identifiers.ebayId` | string | Identifiant eBay du produit |
| `identifiers.rakutenId` | string | Identifiant de la fiche produit Rakuten |

### `buyback` : la cote

| Champ | Type | Description |
|---|---|---|
| `buyback.currency` | string | `EUR` |
| `buyback.argus` | number | Cote de référence, en euros. Pour un jeu rétro en cartouche, c'est la cote du jeu seul (égale à `retrogaming.loose`) |
| `buyback.source` | string | `argus` : cote calculée sur les ventes. `derived_from_evolution_30` : pas de cote, valeur estimée à partir des prix relevés sur 30 jours |
| `buyback.estimated` | number | Présent seulement quand `source` vaut `derived_from_evolution_30` : la valeur estimée (égale à `argus`) |
| `buyback.is_retrogaming` | integer | `1` pour un jeu rétro, sinon `0` |
| `buyback.retrogaming.support` | string | `cartridge` ou `cd` |
| `buyback.retrogaming.loose` | number | Cartouche seulement : cote du jeu seul, sans boîte ni notice |
| `buyback.retrogaming.cib` | number | Cartouche seulement : cote complet en boîte (*complete in box* : jeu, boîte, notice) |

Pour un jeu rétro sur disque (`support` = `cd`), il n'y a pas de distinction jeu seul / complet : la cote est dans
`buyback.argus`.

La cote est une valeur de marché de l'occasion, pas un prix de rachat : à vous d'y appliquer votre taux de reprise.

### `marketplaces` : les offres relevées

| Champ | Type | Description |
|---|---|---|
| `marketplaces.offers[]` | object[] | Offres relevées chez les marchands en ligne |
| `marketplaces.offers[].marketplace` | string | Marchand (`amazon`, `fnac`…) |
| `marketplaces.offers[].link` | string | Lien vers l'offre, quand il est connu |
| `marketplaces.offers[].price` | number | Prix de l'article |
| `marketplaces.offers[].shipping` | number | Frais de port, quand ils sont connus |
| `marketplaces.offers[].total` | number | Prix port compris |
| `marketplaces.best.marketplace` | string | Marchand du meilleur prix des 30 derniers jours |
| `marketplaces.best.total` | number | Meilleur prix port compris des 30 derniers jours |

Ces prix justifient la cote : ils permettent de vérifier qu'elle est cohérente avec le marché.

### `images` et `videos`

| Champ | Type | Description |
|---|---|---|
| `images.cover` | string | Jaquette. Une image générique quand le jeu n'en a pas |
| `images.platform` | string | Logo de la plateforme |
| `images.screenshots[]` | object[] | Captures d'écran : `url`, `thumb` (vignette), `source` (origine) |
| `videos[]` | object[] | Vidéos du jeu |
| `videos[].source` | string | `youtube`, ou l'origine d'une bande-annonce |
| `videos[].embed_url` | string | YouTube : adresse à mettre dans un `<iframe>` |
| `videos[].name` | string | Bande-annonce : titre |
| `videos[].mp4` | string | Bande-annonce : fichier MP4 |
| `videos[].hls` | string | Bande-annonce : flux HLS (`.m3u8`) |
| `videos[].thumb` | string | Bande-annonce : image d'aperçu |

Captures, vidéos, éditeur, développeur et PEGI manquent sur une partie du catalogue, surtout en rétro.

### `history`

| Champ | Type | Description |
|---|---|---|
| `history.months[]` | object[] | Cote médiane mois par mois, sur les 12 derniers mois, du plus ancien au plus récent |
| `history.months[].period` | string | Mois, en français (`Novembre 24`) |
| `history.months[].median_buyback` | number | Cote médiane du mois, en euros |

### `meta`

Voir [Conventions](conventions.md#bloc-meta). `meta.updated_at` donne la date de dernière mise à jour de la fiche, en
ISO 8601.

## Erreurs

| HTTP | `error` | Cas |
|---|---|---|
| 400 | `invalid_ean` | Le code n'a pas 13 chiffres |
| 404 | `not_found` | Code absent du catalogue (ni jeu, ni livre) |

Liste complète : [Erreurs](erreurs.md).
