# Journal des versions

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/). Les versions du client PHP suivent
[Semantic Versioning](https://semver.org/lang/fr/). Le format de l'API reste `v1` : les champs ajoutés n'en changent pas
la version.

## [1.1.1] - 2026-12-16

### Documentation
- Documentation de référence dans `docs/` : conventions, jetons et limites, erreurs, une page par univers avec tous les
  champs renvoyés, client PHP.
- Spécification OpenAPI 3.1 (`openapi.yaml`).
- `buyback.argus` d'un jeu rétro en cartouche : c'est la cote du jeu seul ; l'exemple précédent indiquait à tort la
  cote complet en boîte.

### Modifié
- `examples/get_item.php` tolère les champs absents (jeu sur disque, référence sans offres ni historique).
- Description du paquet Composer : les trois univers (jeux vidéo, BD / mangas / comics, cartes).
- `User-Agent` du client : `voxsoft-php/1.1.1`.

## [1.1.0] - 2026-12-16

### Ajouté
- Cartes à collectionner Pokémon, Magic: The Gathering, One Piece Card Game : routes `/v1/cards` (recherche, fiche,
  cotes d'une liste, jeux, blocs, séries, cartes d'une série) et méthodes du client (`searchCards`, `getCard`,
  `getCardQuotes`, `getCardGames`, `getCardBlocs`, `getCardSeries`, `getSeriesCards`).
- BD, mangas et comics par ISBN sur `/v1/ean/{code}` (`universe` : `book`).
- Champs jeux vidéo : `universe`, `release_date`, `popularity`, `game` (région, genre, franchise, éditeur, développeur,
  PEGI…), `images.screenshots`, `videos`.
- Décompte en jetons : `meta.credits_used`, `meta.credits_left`, en-têtes `X-RateLimit-*-Day` et `X-RateLimit-*-Month`.
- Exemple `examples/get_card.php`.

### Modifié
- Le client accepte une adresse de base (`$baseUrl`) pour les environnements de test.

## [1.0.0] - 2026-02-25

### Ajouté
- Client PHP de l'API VoxSoft : `getByEan()` pour la fiche et la cote d'un jeu vidéo par EAN.
- `ApiException` avec code HTTP et code d'erreur.

[1.1.1]: https://github.com/e5k1m0/voxsoft-api/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/e5k1m0/voxsoft-api/releases/tag/v1.1.0
[1.0.0]: https://github.com/e5k1m0/voxsoft-api/commit/2d292f6
