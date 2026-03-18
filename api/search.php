<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$config = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../classes/OmdbClient.php';
require_once __DIR__ . '/../classes/MovieSearchService.php';

$apiKey = (string)($config['omdb']['api_key'] ?? '');
$baseUrl = (string)($config['omdb']['base_url'] ?? 'https://www.omdbapi.com/');
$query = trim((string)($_GET['q'] ?? ''));
$page = (int)($_GET['page'] ?? 1);

if ($apiKey === '' || $apiKey === 'YOUR_OMDB_API_KEY') {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'OMDb API key is missing. Add it in config.php or set OMDB_API_KEY.',
        'movies' => [],
    ]);
    exit;
}

$client = new OmdbClient($apiKey, $baseUrl);
$service = new MovieSearchService($client);
$result = $service->searchWithDetails($query, max(1, $page));

echo json_encode($result, JSON_UNESCAPED_SLASHES);
