# Erreurs

Une erreur renvoie un code HTTP 4xx ou 5xx et un corps JSON de la forme :

```json
{
  "success": false,
  "error": "not_found",
  "message": "Carte inconnue."
}
```

- `error` est un code stable, à utiliser dans votre code.
- `message` est un texte lisible, qui peut changer : ne le testez pas.
- Une erreur ne coûte aucun jeton.

## Codes

| HTTP | `error` | Cause | Que faire |
|---|---|---|---|
| 400 | `invalid_ean` | Le code n'a pas exactement 13 chiffres | Vérifier le code (EAN-13 ou ISBN-13, sans tiret ni espace) |
| 400 | `invalid_route` | Route inconnue sous `/v1/cards`, `/v1/games` ou `/v1/books` | Vérifier l'adresse |
| 400 | `invalid_query` | `q` absent, ou hors de 2 à 100 caractères | |
| 400 | `invalid_game` | `game` différent de `pokemon`, `magic`, `one-piece`, ou absent quand il est requis | |
| 400 | `invalid_type` | `type` hors des valeurs admises | Voir [Cartes](cartes.md#recherche) |
| 400 | `invalid_platform` | `platform` absent quand il est requis, ou console qui n'est plus en vente | Prendre un code de `/v1/platforms` ; une autre console se cote par `/v1/ean/{code}` |
| 400 | `invalid_category` | `category` différent de `bd`, `manga`, `comics` | |
| 400 | `invalid_ids` | `ids` vide ou mal formé | Identifiants séparés par des virgules |
| 400 | `too_many_ids` | Plus de 50 identifiants | Découper la liste |
| 401 | `unauthorized` | Clé absente, inconnue ou suspendue ; abonnement API terminé | Vérifier la clé et l'abonnement |
| 404 | `not_found` | Code, carte ou série absents du catalogue ; adresse inconnue | Ne pas réessayer le même code dans la journée |
| 405 | `method_not_allowed` | Méthode autre que `GET` | |
| 429 | `rate_limited` | Limite par minute atteinte, ou crédit du mois qui ne couvre pas l'appel | Voir [Jetons et limites](jetons-et-limites.md#quand-une-limite-est-atteinte) |
| 500 | `server_error` | Erreur interne | Réessayer plus tard ; donner le `request_id` au support si elle persiste |
| 502 | `upstream_error` | Service temporairement indisponible | Réessayer après quelques secondes, avec un délai croissant |

## Réessayer

| Code | Réessayer ? |
|---|---|
| 400, 401, 404, 405 | Non : la même requête donnera la même réponse |
| 429 | Oui, après `Retry-After` (minute) ou après la remise à zéro du crédit (mois) |
| 500, 502 | Oui, avec un délai croissant (1 s, 2 s, 4 s…) |

## Client PHP

Le client PHP transforme ces réponses en exceptions :

| Exception | Quand |
|---|---|
| `Voxsoft\ApiException` | L'API a répondu une erreur. `getHttpCode()` donne le code HTTP, `getErrorCode()` le code `error` |
| `InvalidArgumentException` | Le client a refusé l'appel avant de l'envoyer : clé vide, code qui n'a pas 13 chiffres, liste d'identifiants vide, console ou univers absent |
| `RuntimeException` | Erreur réseau, ou réponse qui n'est pas du JSON |

Voir [Client PHP](client-php.md).
