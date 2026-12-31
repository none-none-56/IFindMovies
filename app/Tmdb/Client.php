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

    /** @return Collection<int, Title> */
    public function popular(string $type): Collection
    {
        return $this->titles($type, $this->cached("{$type}/popular", [], self::HOUR));
    }

    /** @return Collection<int, Title> */
    public function nowPlaying(): Collection
    {
        return $this->titles('movie', $this->cached('movie/now_playing', [], self::HOUR));
    }

    /** @return Collection<int, Title> */
    public function topRated(string $type): Collection
    {
        return $this->titles($type, $this->cached("{$type}/top_rated", [], self::HOUR));
    }

    /** @return Collection<int, SearchResult> */
    public function search(string $query): Collection
    {
        /** @var list<array<string, mixed>> $results */
        $results = $this->cached('search/multi', ['query' => $query], self::HOUR)['results'] ?? [];

        return collect($results)
            ->whereIn('media_type', ['movie', 'tv', 'person'])
            ->map(fn (array $result) => SearchResult::fromApi($result))
            ->values();
    }

    public function title(string $type, int $id): ?TitleDetails
    {
        $title = $this->find("{$type}/{$id}", ['append_to_response' => 'credits,videos,images,watch/providers']);

        return $title ? TitleDetails::fromApi($type, $title) : null;
    }

    /** @return array<string, string> Country names by two-letter code */
    public function regions(): array
    {
        $regions = array_column(
            $this->cached('watch/providers/regions', [], self::DAY)['results'] ?? [], 'english_name', 'iso_3166_1',
        );
        asort($regions);

        return $regions;
    }

    /** @return Collection<int, Person> */
    public function popularPeople(): Collection
    {
        /** @var list<array<string, mixed>> $results */
        $results = $this->cached('person/popular', [], self::HOUR)['results'] ?? [];

        return collect($results)->map(fn (array $person) => Person::fromApi($person));
    }

    public function person(int $id): ?PersonDetails
    {
        $person = $this->find("person/{$id}", ['append_to_response' => 'combined_credits']);

        return $person ? PersonDetails::fromApi($person) : null;
    }

    /**
     * @param  array<string, string>  $query
     * @return array<string, mixed>|null
     */
    private function find(string $path, array $query): ?array
    {
        try {
            return $this->cached($path, $query, self::DAY);
        } catch (TmdbUnavailable $e) {
            if ($e->getCode() === 404) {
                return null;
            }

            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $response
     * @return Collection<int, Title>
     */
    private function titles(string $type, array $response): Collection
    {
        /** @var list<array<string, mixed>> $results */
        $results = $response['results'] ?? [];
        $genres = array_column($this->cached("genre/{$type}/list", [], self::DAY)['genres'] ?? [], 'name', 'id');

        return collect($results)->map(fn (array $title) => Title::fromApi($type, $title, $genres));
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
