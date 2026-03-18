<?php

declare(strict_types=1);

require_once __DIR__ . '/OmdbClient.php';

class MovieSearchService
{
    private OmdbClient $client;

    public function __construct(OmdbClient $client)
    {
        $this->client = $client;
    }

    public function searchWithDetails(string $query, int $page = 1, int $limit = 6): array
    {
        $query = trim($query);

        if ($query === '') {
            return [
                'success' => false,
                'message' => 'Please enter a movie name.',
                'movies' => [],
            ];
        }

        if (mb_strlen($query) > 100) {
            return [
                'success' => false,
                'message' => 'Search query is too long.',
                'movies' => [],
            ];
        }

        $search = $this->client->searchMovies($query, $page);

        if (($search['Response'] ?? 'False') === 'False') {
            return [
                'success' => false,
                'message' => $search['Error'] ?? 'No movies found.',
                'movies' => [],
                'totalResults' => 0,
            ];
        }

        $items = $search['Search'] ?? [];
        $items = array_slice($items, 0, max(1, $limit));
        $movies = [];

        foreach ($items as $item) {
            $imdbId = $item['imdbID'] ?? '';

            if ($imdbId === '') {
                continue;
            }

            $details = $this->client->getMovieByImdbId($imdbId);
            $movies[] = $this->normalizeMovie($item, $details);
        }

        return [
            'success' => true,
            'message' => 'Movies loaded successfully.',
            'movies' => $movies,
            'totalResults' => (int)($search['totalResults'] ?? 0),
        ];
    }

    private function normalizeMovie(array $item, array $details): array
    {
        $poster = $item['Poster'] ?? 'N/A';

        if ($poster === 'N/A' || $poster === '') {
            $poster = 'https://via.placeholder.com/320x470?text=No+Poster';
        }

        return [
            'title' => $details['Title'] ?? ($item['Title'] ?? 'Unknown Title'),
            'year' => $details['Year'] ?? ($item['Year'] ?? 'N/A'),
            'rated' => $details['Rated'] ?? 'N/A',
            'runtime' => $details['Runtime'] ?? 'N/A',
            'genre' => $details['Genre'] ?? 'N/A',
            'director' => $details['Director'] ?? 'N/A',
            'actors' => $details['Actors'] ?? 'N/A',
            'plot' => $details['Plot'] ?? 'No plot available.',
            'language' => $details['Language'] ?? 'N/A',
            'imdbRating' => $details['imdbRating'] ?? 'N/A',
            'imdbId' => $item['imdbID'] ?? '',
            'poster' => $poster,
            'type' => $item['Type'] ?? 'movie',
        ];
    }
}
