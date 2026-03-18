<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';
$title = (string)($config['app']['title'] ?? 'Movie Search App');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="bg-pattern"></div>

    <main class="container">
        <header class="hero">
            <p class="eyebrow">OMDb Powered</p>
            <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle">Search any movie and instantly view poster, cast, ratings, runtime, and story details.</p>

            <form id="search-form" class="search-form" autocomplete="off">
                <input
                    type="text"
                    id="movie-query"
                    name="q"
                    placeholder="Try: Interstellar, Parasite, Avengers..."
                    required
                >
                <button type="submit" id="search-btn">Search</button>
            </form>
        </header>

        <section class="results-wrap">
            <div id="status" class="status">Search a movie title to begin.</div>
            <div id="results" class="movie-grid"></div>
        </section>
    </main>

    <template id="movie-card-template">
        <article class="movie-card">
            <div class="poster-wrap">
                <img class="poster" alt="Movie poster" loading="lazy">
                <span class="type-tag"></span>
            </div>
            <div class="content">
                <h2 class="title"></h2>
                <div class="meta-line"></div>
                <p class="plot"></p>
                <ul class="facts"></ul>
                <a class="imdb-link" target="_blank" rel="noopener noreferrer">View on IMDb</a>
            </div>
        </article>
    </template>

    <script src="assets/js/app.js"></script>
</body>
</html>
