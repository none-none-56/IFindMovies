# IFindMovies

[![CI](https://github.com/none-none-56/IFindMovies/actions/workflows/ci.yml/badge.svg)](https://github.com/none-none-56/IFindMovies/actions/workflows/ci.yml)

Browse popular and now playing movies, search, and see cast, images and trailers. Built with Laravel, Livewire and Tailwind CSS, using data from [TMDB](https://www.themoviedb.org).

## Run it

You need a free TMDB token. Create one in your [TMDB API settings](https://www.themoviedb.org/settings/api) and copy the "API Read Access Token".

You also need PHP 8.3+, Composer and Node 22+.

```console
git clone https://github.com/none-none-56/IFindMovies.git
cd IFindMovies
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

Put your token in `.env` as `TMDB_TOKEN`, then run `php artisan serve` and open http://localhost:8000.

### With Docker

```console
export TMDB_TOKEN=your-token
export APP_KEY="base64:$(openssl rand -base64 32)"
docker compose up --build
```

Then open http://localhost:8080. Keep the same `APP_KEY` between runs.

## Checks

```console
composer lint
composer analyse
composer test
```

The tests use fake TMDB responses, so they don't need a token.

## Next

The plan is to answer one question: what can we all watch? Friends in different countries open a shared link, pick their country and streaming services, and vote on the movies everyone can stream.

## License

[MIT](LICENSE)

This product uses the TMDB API but is not endorsed or certified by TMDB.
