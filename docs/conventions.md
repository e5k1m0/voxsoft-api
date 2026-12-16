# Conventions

Règles communes à toutes les routes de l'API VoxSoft v1.

## Adresse

```
https://api.voxsoft.fr/v1
```

HTTPS obligatoire. Toutes les routes sont en `GET`.

## Authentification

Chaque appel porte la clé API du compte, de préférence dans l'en-tête `Authorization` :

```
Authorization: Bearer VOTRE_CLÉ
```

L'en-tête `X-API-Key: VOTRE_CLÉ` est aussi accepté. La clé se crée dans l'espace VoxSoft, une fois l'accès validé.
Elle ne doit pas figurer dans une page web ni dans une application distribuée : appelez l'API depuis votre serveur.

Une clé absente, inconnue ou suspendue, ou un abonnement API terminé, donne une erreur `401`.

## Format des réponses

- JSON, encodé en UTF-8, `Content-Type: application/json; charset=utf-8`.
- Toute réponse contient `success` : `true` pour une réponse servie, `false` pour une erreur (voir [Erreurs](erreurs.md)).
- Toute réponse servie contient `universe` : `videogame`, `book` ou `card`. C'est ce champ qui dit comment lire le reste.
- Toute réponse servie contient un bloc `meta` (voir plus bas).

### Champs absents

Un champ dont la valeur est inconnue est **absent** de la réponse. Il ne vaut jamais `null` ni `""`. Un tableau vide
est absent lui aussi. Testez la présence d'un champ (`isset`, `in`, `hasOwnProperty`) plutôt que sa valeur.

Exemples : un jeu sans PEGI connu n'a pas de `game.pegi` ; une BD sans cote n'a pas de `buyback.argus` ; une carte sans
cote n'a pas de bloc `buyback` du tout.

### Montants

Les montants sont en euros TTC, en nombres décimaux (`6.4`, `119`). La devise est rappelée dans `buyback.currency`
(`"EUR"`).

### Dates

| Format | Exemple | Utilisé pour |
|---|---|---|
| `AAAA-MM-JJ` | `1990-09-28` | dates connues au jour |
| `AAAA-MM` ou `AAAA` | `1996-12`, `1994` | dates de sortie connues au mois ou à l'année seulement (jeux vidéo, livres) |
| ISO 8601 complet | `2026-12-16T05:12:00+00:00` | `meta.updated_at` des jeux vidéo |

`release_date` peut donc avoir trois longueurs : lisez-le comme une chaîne, pas comme une date complète.

### Popularité

Jeux vidéo et livres portent un bloc `popularity`, quand la donnée existe :

| `level` | `label` |
|---|---|
| `top` | Top ventes |
| `high` | Demande forte |
| `medium` | Demande moyenne |
| `low` | Demande faible |

Le palier tient compte des ventes en ligne et, pour les jeux vidéo, de l'intérêt des collectionneurs. Il sert à savoir
ce qui se revend vite. Les cartes n'ont pas de bloc `popularity`.

## Bloc `meta`

| Champ | Type | Description |
|---|---|---|
| `version` | string | Version du format : `v1` |
| `source` | string | Base qui a servi la réponse : `voxbd` (livres), `voxcard` (cartes). Absent pour les jeux vidéo |
| `updated_at` | string | Date de mise à jour de la donnée, quand elle est connue |
| `cache_ttl_seconds` | integer | Durée de validité conseillée de la réponse (fiches EAN / ISBN) |
| `request_id` | string | Identifiant de l'appel, à donner au support en cas de problème |
| `credits_used` | integer | Jetons décomptés pour cet appel |
| `credits_left` | integer | Jetons restants après l'appel (le plus petit du crédit du jour et du crédit du mois) |

## Cache

Les fiches (`/v1/ean/{code}` et `/v1/cards/{id}`) portent un en-tête `ETag`. Renvoyez-le dans `If-None-Match` lors de
l'appel suivant : si la fiche n'a pas changé, la réponse est un `304 Not Modified` sans corps.

Les réponses portent `Cache-Control: private` : elles sont propres à votre clé et ne doivent pas être stockées dans un
cache partagé. Les fiches EAN / ISBN se gardent 24 heures (`max-age=86400`), comme les référentiels de cartes (jeux,
blocs, séries).

## En-têtes de réponse

| En-tête | Description |
|---|---|
| `ETag` | Empreinte de la fiche, pour `If-None-Match` |
| `X-RateLimit-Limit-Minute`, `X-RateLimit-Remaining-Minute`, `X-RateLimit-Reset-Minute` | Appels par minute |
| `X-RateLimit-Limit-Day`, `X-RateLimit-Remaining-Day`, `X-RateLimit-Reset-Day` | Jetons du jour |
| `X-RateLimit-Limit-Month`, `X-RateLimit-Remaining-Month`, `X-RateLimit-Reset-Month` | Jetons du mois |
| `Retry-After` | Secondes à attendre, sur un `429` dû à la limite par minute |

Les dates de remise à zéro (`Reset`) sont à l'heure de Paris, au format `AAAA-MM-JJ HH:MM:SS`. Le détail est dans
[Jetons et limites](jetons-et-limites.md).

## Versions

Le format est versionné dans l'adresse (`/v1`). À l'intérieur de `v1`, l'API peut ajouter des champs, jamais en retirer
ni en changer le sens. Ignorez les champs que vous ne connaissez pas. Les évolutions sont listées dans le
[CHANGELOG](../CHANGELOG.md).

## Navigateur

L'API répond aux requêtes CORS (`Access-Control-Allow-Origin: *`) et expose les en-têtes de quota, pour les tests depuis
la documentation. En production, l'appel se fait depuis votre serveur, pour que la clé reste privée.
