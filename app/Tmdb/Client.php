<?php

namespace App\Tmdb;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class Client
{
    private const HOUR = 3600;

    private const DAY = 86400;

    // Streaming only. Everyone can already rent or buy almost anything.
    private const STREAMING = ['flatrate', 'free', 'ads'];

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

    /** @return Collection<int, Service> Most used first */
    public function services(string $region): Collection
    {
        /** @var list<array<string, mixed>> $services */
        $services = $this->cached('watch/providers/movie', ['watch_region' => $region], self::DAY)['results'] ?? [];
        $byPriority = collect($services)
            ->sortBy(fn (array $service) => $service['display_priorities'][$region] ?? PHP_INT_MAX);

        return collect(Service::list($byPriority->all()));
    }

    /**
     * A page of movies streaming on any of the services, most popular first.
     *
     * @param  list<int>  $services
     * @param  array<string, string>  $filters  Extra TMDB filters, such as genres
     * @return array{total: int, pages: int, movies: Collection<int, Title>}
     */
    public function streamingOn(string $region, array $services, int $page = 1, array $filters = []): array
    {
        $response = $this->cached('discover/movie', [
            'watch_region' => $region,
            'with_watch_providers' => implode('|', $services),
            'with_watch_monetization_types' => implode('|', self::STREAMING),
            'sort_by' => 'popularity.desc',
            'page' => (string) $page,
            ...$filters,
        ], self::HOUR);

        return [
            'total' => $response['total_results'] ?? 0,
            'pages' => $response['total_pages'] ?? 0,
            'movies' => $this->titles('movie', $response),
        ];
    }

    /**
     * Which services stream each movie, in every country.
     * Movies we couldn't look up are left out, so callers never treat them as available.
     *
     * @param  list<int>  $ids
     * @return array<int, array<string, list<int>>> Service ids by movie id and country code
     */
    public function streamingServices(array $ids): array
    {
        $key = fn (int $id) => "tmdb:streaming:{$id}";
        $found = array_filter(array_combine($ids, array_map(fn (int $id) => Cache::get($key($id)), $ids)), is_array(...));
        $missing = array_values(array_diff($ids, array_keys($found)));

        $responses = $missing ? Http::pool(fn (Pool $pool) => array_map(
            fn (int $id) => $this->configure($pool->as((string) $id))->get("movie/{$id}/watch/providers"), $missing,
        ), 10) : [];

        foreach ($missing as $id) {
            $response = $responses[$id] ?? null;

            if (! $response instanceof Response || ! $response->successful()) {
                continue;
            }

            $found[$id] = array_map(fn (array $offers) => array_values(array_unique(array_column(
                array_merge(...array_map(fn (string $kind) => $offers[$kind] ?? [], self::STREAMING)), 'provider_id',
            ))), $response->json('results') ?? []);

            Cache::put($key($id), $found[$id], self::DAY);
        }

        return $found;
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
            return $this->configure(Http::createPendingRequest())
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

    private function configure(PendingRequest $request): PendingRequest
    {
        return $request
            ->baseUrl($this->url)
            ->withToken($this->token)
            ->acceptJson()
            ->connectTimeout(3)
            ->timeout(8);
    }
}
