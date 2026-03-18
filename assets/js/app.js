const form = document.getElementById('search-form');
const queryInput = document.getElementById('movie-query');
const searchBtn = document.getElementById('search-btn');
const statusEl = document.getElementById('status');
const resultsEl = document.getElementById('results');
const cardTemplate = document.getElementById('movie-card-template');

function setStatus(message) {
    statusEl.textContent = message;
}

function createFactItem(label, value) {
    const li = document.createElement('li');
    li.textContent = `${label}: ${value}`;
    return li;
}

function renderMovies(movies) {
    resultsEl.innerHTML = '';

    movies.forEach((movie, index) => {
        const cardNode = cardTemplate.content.firstElementChild.cloneNode(true);
        const poster = cardNode.querySelector('.poster');
        const typeTag = cardNode.querySelector('.type-tag');
        const title = cardNode.querySelector('.title');
        const metaLine = cardNode.querySelector('.meta-line');
        const plot = cardNode.querySelector('.plot');
        const facts = cardNode.querySelector('.facts');
        const imdbLink = cardNode.querySelector('.imdb-link');

        poster.src = movie.poster;
        poster.alt = `${movie.title} poster`;
        typeTag.textContent = movie.type;
        title.textContent = movie.title;
        metaLine.textContent = `${movie.year} • ${movie.runtime} • IMDb ${movie.imdbRating}`;
        plot.textContent = movie.plot;

        facts.appendChild(createFactItem('Genre', movie.genre));
        facts.appendChild(createFactItem('Rated', movie.rated));
        facts.appendChild(createFactItem('Director', movie.director));
        facts.appendChild(createFactItem('Actors', movie.actors));
        facts.appendChild(createFactItem('Language', movie.language));

        imdbLink.href = `https://www.imdb.com/title/${movie.imdbId}/`;

        cardNode.style.animationDelay = `${index * 70}ms`;
        resultsEl.appendChild(cardNode);
    });
}

async function searchMovies(query) {
    const encoded = encodeURIComponent(query);
    const response = await fetch(`api/search.php?q=${encoded}`);

    if (!response.ok) {
        throw new Error('Unable to search right now.');
    }

    return response.json();
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const query = queryInput.value.trim();

    if (!query) {
        setStatus('Please type a movie name.');
        return;
    }

    searchBtn.disabled = true;
    setStatus('Searching movies...');
    resultsEl.innerHTML = '';

    try {
        const data = await searchMovies(query);

        if (!data.success) {
            setStatus(data.message || 'No movies found.');
            return;
        }

        if (!Array.isArray(data.movies) || data.movies.length === 0) {
            setStatus('No results found for that title.');
            return;
        }

        renderMovies(data.movies);
        setStatus(`Showing ${data.movies.length} movie(s).`);
    } catch (error) {
        setStatus(error.message || 'Something went wrong.');
    } finally {
        searchBtn.disabled = false;
    }
});
