<?php

namespace App\Tmdb;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class Client
{
    private const HOUR = 3600;

    private const DAY = 86400;

    public function __construct(
        private readonly string $url,
        private readonly string $token,
    ) {}

    /** @return Collection<int, Movie> */
    public function popular(): Collection
    {
        return $this->movies($this->cached('movie/popular', [], self::HOUR));
    }

    /** @return Collection<int, Movie> */
    public function nowPlaying(): Collection
    {
        return $this->movies($this->cached('movie/now_playing', [], self::HOUR));
    }

    /** @return Collection<int, Movie> */
    public function search(string $query): Collection
    {
        return $this->movies($this->cached('search/movie', ['query' => $query], self::HOUR));
    }

    public function movie(int $id): ?MovieDetails
    {
        try {
            $movie = $this->cached("movie/{$id}", ['append_to_response' => 'credits,videos,images'], self::DAY);
        } catch (TmdbUnavailable $e) {
            if ($e->getCode() === 404) {
                return null;
            }

            throw $e;
        }

        return MovieDetails::fromApi($movie);
    }

    /** @return array<int, string> */
    private function genres(): array
    {
        return array_column($this->cached('genre/movie/list', [], self::DAY)['genres'] ?? [], 'name', 'id');
    }

    /**
     * @param  array<string, mixed>  $response
     * @return Collection<int, Movie>
     */
    private function movies(array $response): Collection
    {
        /** @var list<array<string, mixed>> $results */
        $results = $response['results'] ?? [];
        $genres = $this->genres();

        return collect($results)->map(fn (array $movie) => Movie::fromApi($movie, $genres));
    }

    /**
     * Fresh for $ttl seconds. After that the old copy is still served for a day
     * while a new one is fetched, so a short TMDB outage goes unnoticed.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    private function cached(string $path, array $query, int $ttl): array
    {
        $key = 'tmdb:'.md5($path.'?'.http_build_query($query));

        return Cache::flexible($key, [$ttl, $ttl + self::DAY], fn () => $this->get($path, $query));
    }

    /**
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    private function get(string $path, array $query): array
    {
        try {
            return Http::baseUrl($this->url)
                ->withToken($this->token)
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout(8)
                ->retry(2, 200, fn (Throwable $e) => $e instanceof ConnectionException
                    || ($e instanceof RequestException && $e->response->serverError()))
                ->get($path, $query)
                ->throw()
                ->json();
        } catch (RequestException $e) {
            throw new TmdbUnavailable("TMDB returned {$e->response->status()} for {$path}", $e->response->status(), $e);
        } catch (ConnectionException $e) {
            throw new TmdbUnavailable("Could not reach TMDB for {$path}", 0, $e);
        }
    }
}
