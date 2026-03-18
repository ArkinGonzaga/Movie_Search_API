<?php

declare(strict_types=1);

class OmdbClient
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct(string $apiKey, string $baseUrl = 'https://www.omdbapi.com/')
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function searchMovies(string $query, int $page = 1): array
    {
        return $this->request([
            's' => $query,
            'page' => max(1, $page),
        ]);
    }

    public function getMovieByImdbId(string $imdbId): array
    {
        return $this->request([
            'i' => $imdbId,
            'plot' => 'short',
        ]);
    }

    private function request(array $params): array
    {
        $query = http_build_query(array_merge($params, ['apikey' => $this->apiKey]));
        $url = $this->baseUrl . '/?' . $query;

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            return [
                'Response' => 'False',
                'Error' => 'Unable to connect to OMDb API.',
            ];
        }

        $decoded = json_decode($response, true);

        if (!is_array($decoded)) {
            return [
                'Response' => 'False',
                'Error' => 'Invalid response from OMDb API.',
            ];
        }

        return $decoded;
    }
}
