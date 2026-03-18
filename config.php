<?php

declare(strict_types=1);

return [
    'omdb' => [
        'api_key' => getenv('OMDB_API_KEY') ?: 'e5aeb495',
        'base_url' => 'https://www.omdbapi.com/',
    ],
    'app' => [
        'title' => 'Movie Search',
    ],
];
