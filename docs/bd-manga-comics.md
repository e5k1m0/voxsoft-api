# BD, mangas, comics

Fiche produit et cote d'occasion d'une bande dessinée, d'un manga ou d'un comics, à partir de son ISBN.

```
GET /v1/ean/{code}
```

| Paramètre | Où | Description |
|---|---|---|
| `code` | chemin | ISBN-13 : 13 chiffres, sans tiret (`978…` ou `979…`). Un ISBN-10 se convertit en ISBN-13 avant l'appel |

Les 100 meilleures ventes et les nouveautés de chaque univers (BD, mangas, comics), avec leur ISBN, sont dans
[Listes](listes.md).

Coût : 1 jeton, une seule fois par jour pour un même code. C'est la même route que les jeux vidéo ; le champ `universe`
vaut `book` pour un livre. Les coffrets et artbooks vendus sous un EAN hors ISBN sont aussi trouvés par cette route.

Couverture : 140 000 BD, mangas et comics, dont plus de 137 000 cotés (98 %).

## Exemple

```bash
curl -H "Authorization: Bearer VOTRE_CLÉ" https://api.voxsoft.fr/v1/ean/978XXXXXXXXXX
```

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
    "editions": 3,
    "is_adult": 0
  },
  "buyback": {
    "currency": "EUR",
    "argus": 18,
    "source": "argus",
    "scope": "edition",
    "reliability": 2,
    "reliability_label": "Le prix oscille autour de la cote (écart typique ±2 €).",
    "trend_year": 1
  },
  "images": { "cover": "https://…" },
  "history": {
    "months": [
      { "period": "Octobre 25", "median_buyback": 17 },
      { "period": "Novembre 25", "median_buyback": 18 }
    ]
  },
  "meta": {
    "version": "v1",
    "source": "voxbd",
    "cache_ttl_seconds": 86400,
    "request_id": "req_8c41e0a95b27",
    "credits_used": 1,
    "credits_left": 4986
  }
}
```

Les valeurs de l'exemple sont des illustrations.

## Champs

Tout champ inconnu est absent (voir [Conventions](conventions.md#champs-absents)). La réponse ne reprend pas le code
demandé : il n'y a pas de champ `ean`.

### Racine

| Champ | Type | Description |
|---|---|---|
| `success` | boolean | `true` |
| `universe` | string | `book` |
| `title` | string | Titre, tome compris (`Akira - Tome 1`) |
| `release_date` | string | Date de parution : `AAAA-MM-JJ`, `AAAA-MM` ou `AAAA` |
| `popularity` | object | Palier de demande, d'après le rang de vente en ligne. Voir [Conventions](conventions.md#popularité) |

### `book`

| Champ | Type | Description |
|---|---|---|
| `book.category` | string | `BD`, `Manga` ou `Comics` |
| `book.authors` | string | Auteurs |
| `book.publisher` | string | Éditeur |
| `book.series` | string | Série |
| `book.volume` | integer | Numéro de tome |
| `book.format` | string | Format (`Broché`) |
| `book.editions` | integer | Nombre d'éditions connues de ce titre (rééditions, intégrales, éditions spéciales) |
| `book.is_adult` | integer | `1` pour un titre réservé aux adultes, sinon `0` |

### `buyback` : la cote

| Champ | Type | Description |
|---|---|---|
| `buyback.currency` | string | `EUR` |
| `buyback.argus` | number | Cote d'occasion en euros, arrondie à l'euro |
| `buyback.source` | string | `argus` |
| `buyback.scope` | string | `edition` : cote de l'édition demandée. `cheapest_edition` : l'édition demandée n'a pas de cote, c'est celle de l'édition la moins chère du même titre |
| `buyback.reliability` | integer | Fiabilité de la cote, de 1 à 3 (voir ci-dessous) |
| `buyback.reliability_label` | string | La fiabilité en clair, avec l'écart typique des prix autour de la cote |
| `buyback.trend_year` | integer | Évolution de la cote sur un an, en euros par an (`-3` : la cote perd environ 3 € par an) |

Un livre sans cote n'a que `buyback.currency` : testez la présence de `buyback.argus`.

Fiabilité :

| `reliability` | Signification |
|---|---|
| 3 | Le prix reste proche de la cote (écart typique inférieur à 10 % de la cote) |
| 2 | Le prix oscille autour de la cote (écart typique de 10 à 20 %) |
| 1 | Prix très dispersé, ou moins de mois de données que nécessaire : cote indicative |

Quand la cote évolue fortement (plus de 30 % par an), `reliability_label` le signale et indique le prix actuel probable.

La cote est une valeur de marché de l'occasion, pas un prix de rachat : à vous d'y appliquer votre taux de reprise.

### `images`

| Champ | Type | Description |
|---|---|---|
| `images.cover` | string | Couverture |

### `history`

| Champ | Type | Description |
|---|---|---|
| `history.months[]` | object[] | Cote médiane mois par mois, du plus ancien au plus récent |
| `history.months[].period` | string | Mois, en français (`Novembre 25`) |
| `history.months[].median_buyback` | number | Cote médiane du mois, en euros |

### `meta`

Voir [Conventions](conventions.md#bloc-meta). `meta.source` vaut `voxbd`.

## Erreurs

| HTTP | `error` | Cas |
|---|---|---|
| 400 | `invalid_ean` | Le code n'a pas 13 chiffres |
| 404 | `not_found` | ISBN absent du catalogue |

Liste complète : [Erreurs](erreurs.md).
