# Jetons et limites

L'API se consomme en jetons. Chaque offre donne un crédit mensuel de jetons ; les offres et leurs crédits sont sur
<https://voxsoft.fr/content/api-tarifs.php>.

## Ce que coûte un appel

Le principe : **1 jeton par référence délivrée avec sa cote.**

| Route | Coût |
|---|---|
| `GET /v1/ean/{code}` | 1 jeton |
| `GET /v1/cards/{id}` | 1 jeton |
| `GET /v1/cards/quotes?ids=` | 1 jeton par identifiant demandé |
| `GET /v1/cards/series/{id}` | 1 jeton par carte de la série (102 cartes : 102 jetons) |
| `GET /v1/cards/search` | 1 jeton par tranche de 10 résultats, 1 au minimum |
| `GET /v1/cards/games`, `/blocs`, `/series` | 1 jeton |
| `GET /v1/platforms` | 1 jeton |
| `GET /v1/games/top`, `/v1/games/releases` | 100 jetons la liste, à chaque appel |
| `GET /v1/books/top`, `/v1/books/releases` | 100 jetons la liste, à chaque appel |

Règles de décompte :

- **Une même référence ne compte qu'une fois par jour.** Un EAN ou une carte déjà facturé dans la journée (heure de
  Paris) ne coûte plus rien jusqu'à minuit, quelle que soit la route qui le redonne (fiche, cotes, série).
- **Une liste se paie à chaque appel** : 100 jetons, qu'elle soit redemandée ou non dans la journée. Voir
  [Listes](listes.md).
- **Une erreur ne coûte rien** : `400`, `404`, `502`.
- Dans `/v1/cards/quotes`, un identifiant sans cote est décompté comme les autres.
- Le coût de l'appel est dans `meta.credits_used`, le crédit restant dans `meta.credits_left`.

## Les deux limites

| Limite | Unité | Remise à zéro |
|---|---|---|
| Par minute | appels (erreurs comprises) | chaque minute |
| Par mois | jetons, le crédit de l'offre | le 1er du mois à minuit, heure de Paris |

Il n'y a pas de plafond par jour : vous consommez votre crédit à votre rythme, y compris d'un coup. Surveillez
`meta.credits_left` dans vos traitements en masse.

## Quand une limite est atteinte

La réponse est un `429` :

```json
{
  "success": false,
  "error": "rate_limited",
  "message": "Rate limit exceeded (month): this call costs 102 credits, 40 left",
  "credits_needed": 102,
  "credits_left": 40
}
```

- Le message indique la limite atteinte : `(minute)` ou `(month)`.
- `credits_needed` et `credits_left` sont présents quand l'appel coûte plus que le crédit restant. **Rien n'est décompté
  et rien n'est servi** : redemandez une liste plus courte, ou attendez la remise à zéro.
- Sur la limite par minute, l'en-tête `Retry-After` donne le nombre de secondes à attendre.

## Suivre sa consommation

Chaque réponse porte les en-têtes de quota :

```
X-RateLimit-Limit-Minute: 60
X-RateLimit-Remaining-Minute: 58
X-RateLimit-Reset-Minute: 2026-12-17 14:31:00
X-RateLimit-Limit-Month: 5000
X-RateLimit-Remaining-Month: 4387
X-RateLimit-Reset-Month: 2027-01-01 00:00:00
```

La consommation détaillée, jour par jour, est aussi affichée dans l'espace VoxSoft.

## Bonnes pratiques

- Gardez les fiches en cache 24 heures et utilisez `If-None-Match` (voir [Conventions](conventions.md#cache)).
- Gardez les listes de votre côté : une liste redemandée se repaie.
- Pour coter plusieurs cartes, préférez `/v1/cards/quotes` (50 par appel) à 50 appels `/v1/cards/{id}` : le coût en
  jetons est le même, le nombre d'appels est divisé par 50.
- La recherche de cartes sert à trouver un identifiant, pas à coter : demandez la cote ensuite, sur la carte choisie.
