# IFindMovies

[![CI](https://github.com/none-none-56/IFindMovies/actions/workflows/ci.yml/badge.svg)](https://github.com/none-none-56/IFindMovies/actions/workflows/ci.yml)

**What can we all watch?** The same streaming service has different movies in every country. IFindMovies finds the ones you share.

- **Compare two countries** on the home page and see what overlaps.
- **Open a room** and send the link to your friends. Everyone picks their country and services, and you only see movies all of you can stream.
- **Choose together.** Set a mood and how much time you have, then swipe. When everyone likes the same movie, the room tells you.
- **Can't decide?** Settle it picks one of the best liked movies for you, and skips anything someone turned down.

There are no accounts, and rooms are deleted after a week.

You can also browse movies, TV shows and actors, watch trailers, and check where something is streaming in any country.

Built with Laravel, Livewire and Tailwind CSS, using data from [TMDB](https://www.themoviedb.org) and [JustWatch](https://www.justwatch.com).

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

Put your token in `.env` as `TMDB_TOKEN`, then:

```console
php artisan migrate --force
php artisan serve
```

Open http://localhost:8000. Rooms are kept in a SQLite file, so there is no database to set up.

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

## How matching works

A match has to be in everyone's catalogue, so the app starts with the person who has the fewest movies and checks each of those against everyone else. Rent and buy options don't count. If TMDB can't say where a movie is streaming, it's left out instead of guessed.

## License

[MIT](LICENSE)

This product uses the TMDB API but is not endorsed or certified by TMDB.
