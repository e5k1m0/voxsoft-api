<?php

declare(strict_types=1);

namespace Voxsoft;

use RuntimeException;
use InvalidArgumentException;

/**
 * Voxsoft API Client
 *
 * Client PHP officiel pour l'API Voxsoft : la fiche et la cote d'occasion, en euros,
 * des jeux vidéo (EAN), des BD, mangas et comics (ISBN) et des cartes à collectionner
 * (Pokémon, Magic: The Gathering, One Piece Card Game), plus les meilleures ventes et les
 * nouveautés des consoles en vente et des livres.
 *
 * @see https://www.voxsoft.fr Documentation API
 * @see https://www.voxgaming.fr Plateforme communautaire
 */
class Client
{
    private const BASE_URL = 'https://api.voxsoft.fr';
    private const VERSION = '1.2.0';
    private const TIMEOUT = 15;

    private string $apiKey;
    private int $timeout;
    private string $baseUrl;

    /**
     * @param string $apiKey  Clé API Bearer (obtenue sur voxsoft.fr)
     * @param int    $timeout Timeout cURL en secondes (défaut : 15)
     * @param string $baseUrl Adresse de base de l'API (défaut : https://api.voxsoft.fr)
     *
     * @throws InvalidArgumentException Si la clé API est vide
     */
    public function __construct(string $apiKey, int $timeout = self::TIMEOUT, string $baseUrl = self::BASE_URL)
    {
        if (empty(trim($apiKey))) {
            throw new InvalidArgumentException('La clé API ne peut pas être vide.');
        }

        $this->apiKey  = trim($apiKey);
        $this->timeout = $timeout;
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Récupère la fiche et la cote d'un jeu vidéo par son EAN, ou d'une BD, d'un manga
     * ou d'un comics par son ISBN-13. Le champ `universe` vaut `videogame` ou `book`.
     * Coût : 1 jeton (0 si le code a déjà été facturé dans la journée).
     *
     * Champs : docs/jeux-video.md et docs/bd-manga-comics.md. Un champ inconnu est absent.
     *
     * @param string $ean Code EAN-13 ou ISBN-13 (13 chiffres)
     *
     * @return array{success: bool, universe: string, title?: string, buyback?: array, meta: array}
     *
     * @throws InvalidArgumentException Si l'EAN est invalide
     * @throws RuntimeException         Si la requête échoue
     */
    public function getByEan(string $ean): array
    {
        $ean = trim($ean);

        if (!preg_match('/^\d{13}$/', $ean)) {
            throw new InvalidArgumentException(
                "EAN invalide : « {$ean} ». Un EAN doit contenir exactement 13 chiffres."
            );
        }

        return $this->request('GET', "/v1/ean/{$ean}");
    }

    /**
     * Cherche une carte à collectionner ou un produit scellé : nom, numéro, code de série
     * (« dracaufeu », « pikachu 58/102 », « OP01-120 »). La recherche tolère les fautes de frappe.
     * Les résultats n'ont pas de cote : la recherche sert à trouver la carte, getCard() donne sa cote.
     *
     * Coût : 1 jeton par tranche de 10 résultats (1 au moins).
     *
     * @param string $query Texte cherché (2 à 100 caractères)
     * @param string $game  '' (tous les jeux), 'pokemon', 'magic' ou 'one-piece'
     * @param string $type  '' (tout), 'card', 'sealed', ou un type de scellé : 'booster', 'display', 'etb'…
     * @param int    $limit Nombre de résultats (1 à 20)
     *
     * @return array{success: bool, universe: string, query: string, count: int, cards: array, meta: array}
     *
     * @throws InvalidArgumentException Si la recherche est trop courte
     * @throws RuntimeException         Si la requête échoue
     */
    public function searchCards(string $query, string $game = '', string $type = '', int $limit = 20): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            throw new InvalidArgumentException('La recherche doit contenir au moins 2 caractères.');
        }

        $params = ['q' => $query, 'limit' => $limit];
        if ($game !== '') {
            $params['game'] = $game;
        }
        if ($type !== '') {
            $params['type'] = $type;
        }

        return $this->request('GET', '/v1/cards/search?' . http_build_query($params));
    }

    /**
     * Récupère la fiche complète d'une carte : cote par finition, fiabilité, fourchette, historique.
     * Coût : 1 jeton (0 si la carte a déjà été facturée dans la journée).
     *
     * @param int $id Identifiant de la carte (champ `id` des résultats de recherche)
     *
     * @return array{success: bool, universe: string, id: int, title: string, card: array, images: array, buyback: array, meta: array}
     *
     * @throws InvalidArgumentException Si l'identifiant est invalide
     * @throws RuntimeException         Si la requête échoue
     */
    public function getCard(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant de carte invalide.');
        }

        return $this->request('GET', "/v1/cards/{$id}");
    }

    /**
     * Récupère les cotes d'une liste de cartes, une par finition (50 identifiants au plus).
     * Coût : 1 jeton par carte demandée, une même carte ne comptant qu'une fois par jour.
     *
     * @param int[] $ids Identifiants de cartes
     *
     * @return array{success: bool, universe: string, count: int, quotes: array, meta: array}
     *
     * @throws InvalidArgumentException Si la liste est vide ou trop longue
     * @throws RuntimeException         Si la requête échoue
     */
    public function getCardQuotes(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if (count($ids) === 0 || count($ids) > 50) {
            throw new InvalidArgumentException('Donnez de 1 à 50 identifiants de cartes.');
        }

        return $this->request('GET', '/v1/cards/quotes?ids=' . implode(',', $ids));
    }

    /**
     * Liste les jeux de cartes couverts (Pokémon, Magic, One Piece), avec leurs volumes. Coût : 1 jeton.
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getCardGames(): array
    {
        return $this->request('GET', '/v1/cards/games');
    }

    /**
     * Liste les blocs d'un jeu. Coût : 1 jeton.
     *
     * @param string $game 'pokemon', 'magic' ou 'one-piece'
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getCardBlocs(string $game): array
    {
        return $this->request('GET', '/v1/cards/blocs?' . http_build_query(['game' => $game]));
    }

    /**
     * Liste les séries d'un bloc. Coût : 1 jeton.
     *
     * @param int $blocId Identifiant du bloc (champ `id` de getCardBlocs)
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getCardSeries(int $blocId): array
    {
        return $this->request('GET', '/v1/cards/series?bloc=' . $blocId);
    }

    /**
     * Récupère les cartes d'une série, dans l'ordre, avec la cote de leur finition principale.
     * Coût : 1 jeton par carte (une série de 102 cartes : 102 jetons), une même carte ne comptant qu'une fois par jour.
     *
     * @param int $seriesId Identifiant de la série (champ `id` de getCardSeries)
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getSeriesCards(int $seriesId): array
    {
        return $this->request('GET', "/v1/cards/series/{$seriesId}");
    }

    /**
     * Liste les consoles encore en vente : celles qui ont un top et des nouveautés. Coût : 1 jeton.
     *
     * @return array{success: bool, universe: string, platforms: array, meta: array}
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getPlatforms(): array
    {
        return $this->request('GET', '/v1/platforms');
    }

    /**
     * Les 100 jeux les plus vendus d'une console en vente, avec leur EAN et leur cote.
     * Coût : 100 jetons à chaque appel.
     *
     * @param string $platform Code de console de getPlatforms() : 'ps5', 'ps4', 'switch-2', 'switch', 'xbox-series'
     *
     * @return array{success: bool, universe: string, list: string, platform: string, count: int, items: array, meta: array}
     *
     * @throws InvalidArgumentException Si la console est vide
     * @throws RuntimeException         Si la requête échoue
     */
    public function getGameTop(string $platform): array
    {
        $platform = trim($platform);

        if ($platform === '') {
            throw new InvalidArgumentException('Indiquez une console (code de getPlatforms()).');
        }

        return $this->request('GET', '/v1/games/top?' . http_build_query(['platform' => $platform]));
    }

    /**
     * Les jeux sortis dans les 90 derniers jours ou à sortir dans les 6 prochains mois, sur les consoles en vente,
     * avec leur EAN, sans cote. Coût : 100 jetons à chaque appel.
     *
     * @param string $platform '' (toutes les consoles en vente) ou un code de getPlatforms()
     *
     * @return array{success: bool, universe: string, list: string, released_from: string, released_to: string, count: int, items: array, meta: array}
     *
     * @throws RuntimeException Si la requête échoue
     */
    public function getGameReleases(string $platform = ''): array
    {
        $platform = trim($platform);
        $query = $platform !== '' ? '?' . http_build_query(['platform' => $platform]) : '';

        return $this->request('GET', '/v1/games/releases' . $query);
    }

    /**
     * Les 100 BD, mangas ou comics les plus vendus, avec leur ISBN et leur cote. Coût : 100 jetons à chaque appel.
     *
     * @param string $category 'bd', 'manga' ou 'comics'
     *
     * @return array{success: bool, universe: string, list: string, category: string, count: int, items: array, meta: array}
     *
     * @throws InvalidArgumentException Si l'univers est inconnu
     * @throws RuntimeException         Si la requête échoue
     */
    public function getBookTop(string $category): array
    {
        return $this->request('GET', '/v1/books/top?' . http_build_query(['category' => $this->bookCategory($category)]));
    }

    /**
     * Les BD, mangas ou comics sortis dans les 90 derniers jours ou à sortir dans les 6 prochains mois, avec leur ISBN,
     * sans cote. Coût : 100 jetons à chaque appel.
     *
     * @param string $category 'bd', 'manga' ou 'comics'
     *
     * @return array{success: bool, universe: string, list: string, category: string, released_from: string, released_to: string, count: int, items: array, meta: array}
     *
     * @throws InvalidArgumentException Si l'univers est inconnu
     * @throws RuntimeException         Si la requête échoue
     */
    public function getBookReleases(string $category): array
    {
        return $this->request('GET', '/v1/books/releases?' . http_build_query(['category' => $this->bookCategory($category)]));
    }

    /**
     * Vérifie l'univers d'une liste de livres avant l'envoi : une faute de frappe ne consomme aucun jeton.
     *
     * @throws InvalidArgumentException Si l'univers est inconnu
     */
    private function bookCategory(string $category): string
    {
        $category = strtolower(trim($category));

        if (!in_array($category, ['bd', 'manga', 'comics'], true)) {
            throw new InvalidArgumentException("Univers inconnu : « {$category} ». Valeurs : bd, manga, comics.");
        }

        return $category;
    }

    /**
     * Exécute une requête HTTP vers l'API Voxsoft.
     *
     * @param string $method   Méthode HTTP (GET, POST…)
     * @param string $endpoint Endpoint relatif (ex: /v1/ean/0045496460402)
     *
     * @return array Réponse JSON décodée
     *
     * @throws RuntimeException En cas d'erreur cURL ou de réponse non-JSON
     */
    private function request(string $method, string $endpoint): array
    {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->apiKey,
                'Accept: application/json',
                'User-Agent: voxsoft-php/' . self::VERSION,
            ],
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        $errno    = curl_errno($ch);

        curl_close($ch);

        if ($errno !== 0) {
            throw new RuntimeException("Erreur cURL ({$errno}) : {$error}");
        }

        $data = json_decode((string) $response, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            throw new RuntimeException(
                'Réponse API invalide (JSON) : ' . json_last_error_msg()
            );
        }

        if ($httpCode >= 400) {
            $message = $data['message'] ?? 'Erreur inconnue';
            $code    = $data['error'] ?? 'unknown';

            throw new ApiException($message, $httpCode, $code);
        }

        return $data;
    }
}
