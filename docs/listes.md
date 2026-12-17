# Listes : meilleures ventes et nouveautés

Deux listes par console et par univers, pour tenir votre catalogue à jour sans chercher les références une à une :

- le **top 100** : les 100 références les plus vendues en ce moment, avec leur cote ;
- les **nouveautés** : les références sorties dans les 90 derniers jours ou à sortir dans les 6 prochains mois, sans cote.

Chaque élément porte son EAN (ou son ISBN). La cote d'une nouveauté se demande ensuite par
[`/v1/ean/{code}`](jeux-video.md), à 1 jeton.

Les valeurs des exemples sont des illustrations.

| Route (`GET`) | Contenu | Coût |
|---|---|---|
| `/v1/platforms` | Les consoles encore en vente | 1 jeton |
| `/v1/games/top?platform=` | Les 100 jeux les plus vendus d'une console, avec leur cote | 100 jetons |
| `/v1/games/releases` | Les jeux sortis ou à sortir, toutes consoles en vente (filtre `platform` facultatif) | 100 jetons |
| `/v1/books/top?category=` | Les 100 BD, mangas ou comics les plus vendus, avec leur cote | 100 jetons |
| `/v1/books/releases?category=` | Les BD, mangas ou comics sortis ou à sortir | 100 jetons |

Une liste coûte 100 jetons **à chaque appel**, quel que soit le nombre d'éléments qu'elle contient. Redemander la même
liste se repaie : gardez-la de votre côté. Si votre crédit ne couvre pas la liste, l'appel est refusé (`429`) et rien
n'est décompté. Une erreur ne coûte rien.

## Ce que les listes couvrent

- **Jeux vidéo : les consoles encore en vente seulement**, données par `/v1/platforms` : PS5, PS4, Switch 2, Switch,
  Xbox Series X|S. Une console qui n'est plus commercialisée (rétro, ancienne génération) n'a pas de liste : ses jeux se
  cotent code par code avec `/v1/ean/{code}`. Une console hors liste donne une erreur `400 invalid_platform`.
- **Livres : trois univers**, `bd`, `manga`, `comics`. Un autre univers donne une erreur `400 invalid_category`.
- **Une nouveauté a une date de sortie connue au jour.** Une référence sans date de sortie n'apparaît jamais dans les
  nouveautés.
- **Les listes ne se paginent pas** : le top compte 100 éléments au plus, les nouveautés tout ce que contient la
  fenêtre de dates. Aucun paramètre de taille, de page ou de dates n'est lu.
- Le classement des meilleures ventes suit les ventes en ligne du moment. Il bouge d'un jour à l'autre.

## Consoles en vente

```
GET /v1/platforms
```

```json
{
  "success": true,
  "universe": "videogame",
  "platforms": [
    { "code": "ps5", "name": "PS5" },
    { "code": "ps4", "name": "PS4" },
    { "code": "switch-2", "name": "Switch 2" },
    { "code": "switch", "name": "Switch" },
    { "code": "xbox-series", "name": "Xbox Series X|S" }
  ],
  "meta": { "version": "v1", "request_id": "req_…", "credits_used": 1, "credits_left": 4999 }
}
```

La liste change rarement : gardez-la en cache (`Cache-Control: private, max-age=86400`).

## Top 100 d'une console

```
GET /v1/games/top?platform=ps5
```

| Paramètre | Où | Description |
|---|---|---|
| `platform` | requête | Obligatoire. Un `code` de `/v1/platforms` |

```json
{
  "success": true,
  "universe": "videogame",
  "list": "top",
  "platform": "ps5",
  "count": 100,
  "items": [
    { "rank": 1, "ean": "XXXXXXXXXXXXX", "title": "…", "platform": "ps5", "release_date": "2026-10-02", "argus": 32 },
    { "rank": 2, "ean": "XXXXXXXXXXXXX", "title": "…", "platform": "ps5", "release_date": "2025-11-14", "argus": 18 }
  ],
  "meta": { "version": "v1", "request_id": "req_…", "credits_used": 100, "credits_left": 4899 }
}
```

Le classement contient aussi les consoles et les éditions spéciales vendues sous leur propre EAN.

## Nouveautés jeux vidéo

```
GET /v1/games/releases
GET /v1/games/releases?platform=switch-2
```

| Paramètre | Où | Description |
|---|---|---|
| `platform` | requête | Facultatif. Un `code` de `/v1/platforms`. Sans lui : toutes les consoles en vente |

```json
{
  "success": true,
  "universe": "videogame",
  "list": "releases",
  "released_from": "2026-09-18",
  "released_to": "2027-06-15",
  "count": 215,
  "items": [
    { "ean": "XXXXXXXXXXXXX", "title": "…", "platform": "switch-2", "release_date": "2027-03-12" },
    { "ean": "XXXXXXXXXXXXX", "title": "…", "platform": "ps5", "release_date": "2026-12-05" }
  ],
  "meta": { "version": "v1", "request_id": "req_…", "credits_used": 100, "credits_left": 4799 }
}
```

`released_from` et `released_to` bornent la fenêtre : 90 jours en arrière, 6 mois en avant. Les éléments sont rangés
du plus récent au plus ancien ; les sorties à venir viennent en tête.

## Top 100 BD, mangas, comics

```
GET /v1/books/top?category=manga
```

| Paramètre | Où | Description |
|---|---|---|
| `category` | requête | Obligatoire. `bd`, `manga` ou `comics` |

```json
{
  "success": true,
  "universe": "book",
  "list": "top",
  "category": "manga",
  "count": 100,
  "items": [
    { "rank": 1, "ean": "978XXXXXXXXXX", "title": "…", "category": "manga", "series": "…", "volume": 114, "release_date": "2026-12-02", "argus": 4 }
  ],
  "meta": { "version": "v1", "source": "voxbd", "request_id": "req_…", "credits_used": 100, "credits_left": 4699 }
}
```

## Nouveautés BD, mangas, comics

```
GET /v1/books/releases?category=bd
```

Même fenêtre que les jeux vidéo (90 jours en arrière, 6 mois en avant), même forme de réponse, sans `rank` ni `argus`.
Un univers chargé comme le manga compte plus d'un millier de titres sur la fenêtre.

## Champs d'un élément

| Champ | Type | Listes | Description |
|---|---|---|---|
| `rank` | integer | top | Rang dans le classement, de 1 à 100 |
| `ean` | string | toutes | EAN-13 (jeu) ou ISBN-13 (livre), à passer à `/v1/ean/{code}` |
| `title` | string | toutes | Titre |
| `platform` | string | jeux vidéo | Code de la console |
| `category` | string | livres | `bd`, `manga` ou `comics` |
| `series` | string | livres | Série, quand elle est connue |
| `volume` | integer | livres | Numéro du tome, quand il est connu |
| `release_date` | string | toutes | Date de sortie `AAAA-MM-JJ`. Toujours présente dans les nouveautés ; absente du top si elle est inconnue |
| `argus` | number | top | Cote d'occasion en euros. Absente si la référence n'a pas encore de cote |

Comme partout dans l'API, un champ inconnu est absent (voir [Conventions](conventions.md#champs-absents)).

## Usage

Les listes servent à tenir **votre** catalogue à jour pendant votre abonnement : les meilleures ventes et les sorties
arrivent chez vous sans les chercher. Les données restent soumises aux
[conditions d'utilisation](https://voxsoft.fr/go/cgu.php) : pas de revente ni de mise à disposition de tiers, et
suppression à la fin de l'abonnement.
