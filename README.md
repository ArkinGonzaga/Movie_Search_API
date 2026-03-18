# Movie Search App (OMDb)

Simple class-based PHP app that searches movies from OMDb and displays poster + details.

## Setup

1. Get an API key from OMDb: https://www.omdbapi.com/apikey.aspx
2. Open `config.php` and replace:
   - `YOUR_OMDB_API_KEY` with your real key
3. Start Apache in XAMPP.
4. Open in browser:
   - `http://localhost/api/`

## Features

- Search movies by title
- Shows poster, title, year, runtime, rating, plot, director, cast, genre
- Responsive modern UI
- Class-based backend structure

## Structure

- `index.php` - frontend page
- `api/search.php` - JSON API endpoint
- `classes/OmdbClient.php` - OMDb HTTP client class
- `classes/MovieSearchService.php` - search/business logic class
- `assets/css/style.css` - app design
- `assets/js/app.js` - fetch + rendering logic
