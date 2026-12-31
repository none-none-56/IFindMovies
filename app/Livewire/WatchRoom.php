<?php

namespace App\Livewire;

use App\Models\Member;
use App\Models\Room;
use App\Rooms\Matcher;
use App\Rooms\Mood;
use App\Tmdb\Client;
use App\Tmdb\Service;
use App\Tmdb\Title;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class WatchRoom extends Component
{
    use RemembersRegion;

    public const MINUTES = [90, 120, 150];

    #[Locked]
    public Room $room;

    #[Locked]
    public int $pages = 3;

    #[Locked]
    public bool $editing = false;

    public string $name = '';

    public string $region = '';

    /** @var array<int, int|string> */
    public array $services = [];

    public function mount(Client $tmdb): void
    {
        $this->region = $this->guessRegion($tmdb);
    }

    public function updatedRegion(): void
    {
        $this->services = [];
    }

    public function save(Client $tmdb): void
    {
        $this->name = trim($this->name);
        $this->validate([
            'name' => 'required|string|max:30',
            'region' => ['required', Rule::in(array_keys($tmdb->regions()))],
        ]);
        $this->validate([
            'services' => 'required|array|max:30',
            'services.*' => ['distinct', Rule::in($tmdb->services($this->region)->pluck('id'))],
        ], ['services.required' => 'Pick at least one service.']);

        $services = array_map(intval(...), array_values($this->services));
        sort($services);
        $details = ['name' => $this->name, 'region' => $this->region, 'services' => $services];

        if ($member = $this->member()) {
            $member->update($details);
        } elseif ($this->room->members()->count() >= Room::MAX_MEMBERS) {
            $this->addError('name', 'This room is full.');

            return;
        } else {
            session([$this->sessionKey() => $this->room->members()->create($details)->id]);
        }

        $this->rememberRegion($this->region);
        $this->editing = false;
    }

    public function edit(): void
    {
        if ($member = $this->member()) {
            $this->fill($member->only('name', 'region', 'services'));
            $this->editing = true;
        }
    }

    public function cancel(): void
    {
        $this->editing = false;
    }

    public function leave(): void
    {
        $this->member()?->delete();
        session()->forget($this->sessionKey());
        $this->reset('name', 'services', 'editing');
    }

    /** Says whether you'd watch a movie. Saying it twice changes nothing. */
    public function rate(Matcher $matcher, int $movieId, bool $wants): void
    {
        $member = $this->member();

        if ($member && $this->matches($matcher, $this->members())['movies']->contains('id', $movieId)) {
            $member->votes()->updateOrCreate(['movie_id' => $movieId], ['wants' => $wants]);
        }
    }

    public function unrate(int $movieId): void
    {
        $this->member()?->votes()->where('movie_id', $movieId)->delete();
    }

    public function setMood(?string $mood): void
    {
        $this->filter(['mood' => $mood ? Mood::tryFrom($mood) : null]);
    }

    public function setMinutes(?int $minutes): void
    {
        $this->filter(['max_minutes' => in_array($minutes, self::MINUTES, true) ? $minutes : null]);
    }

    /** Picks one of the best liked movies at random, for the whole room. */
    public function settle(Matcher $matcher): void
    {
        if (! $this->member()) {
            return;
        }

        $members = $this->members();
        $options = $this->favorites($this->matches($matcher, $members)['movies'], $members);

        if ($options->count() > 1) {
            $options = $options->reject(fn (Title $movie) => $movie->id === $this->room->pick);
        }

        if ($options->isNotEmpty()) {
            $this->room->update(['pick' => $options->random()->id, 'pick_round' => $this->room->pick_round + 1]);
        }
    }

    public function clearPick(): void
    {
        if ($this->member()) {
            $this->room->update(['pick' => null]);
        }
    }

    public function showMore(): void
    {
        $this->pages = min($this->pages + 2, Matcher::MAX_PAGES);
    }

    public function render(Client $tmdb, Matcher $matcher): View
    {
        $member = $this->member();
        $members = $this->members();
        $choosing = ! $member || $this->editing;
        $regions = $tmdb->regions();
        $matches = $choosing || $members->count() < 2 ? null : $this->matches($matcher, $members);
        $movies = $matches['movies'] ?? collect();
        $fans = $this->fans($members);
        $agreed = $movies->filter(fn (Title $movie) => count($fans[$movie->id] ?? []) === $members->count())->values();
        $pick = $movies->firstWhere('id', $this->room->pick);
        $answered = $member ? $member->votes->pluck('wants', 'movie_id') : collect();

        return view('livewire.watch-room', [
            'member' => $member,
            'members' => $members,
            'choosing' => $choosing,
            'regions' => $regions,
            'available' => $choosing && isset($regions[$this->region]) ? $tmdb->services($this->region) : collect(),
            'serviceNames' => $members->mapWithKeys(fn (Member $other) => [$other->id => $this->serviceNames($tmdb, $other)]),
            'matches' => $matches,
            'movies' => $movies,
            'answered' => $answered,
            'deck' => $movies->reject(fn (Title $movie) => $answered->has($movie->id))->take(2)->values(),
            'fans' => $fans,
            'liked' => $movies->filter(fn (Title $movie) => isset($fans[$movie->id]))
                ->sortByDesc(fn (Title $movie) => count($fans[$movie->id]))->take(4)->values(),
            'agreed' => $agreed,
            'pick' => $pick,
            'winner' => $winner = $pick ?? $agreed->first(),
            'watchOn' => fn (Title $movie) => $this->watchOn($tmdb, $members, $movie),
            'reel' => $pick ? $this->favorites($movies, $members)->take(8)->map->backdrop('w780')->filter()->values() : collect(),
        ]);
    }

    /** @param  array<string, mixed>  $filter */
    private function filter(array $filter): void
    {
        if ($this->member()) {
            $this->room->update([...$filter, 'pick' => null]);
            $this->reset('pages');
        }
    }

    /**
     * The movies with the most votes that nobody turned down, or all of those if there are no votes.
     *
     * @param  Collection<int, Title>  $movies
     * @param  Collection<int, Member>  $members
     * @return Collection<int, Title>
     */
    private function favorites(Collection $movies, Collection $members): Collection
    {
        $fans = $this->fans($members);
        $refused = $members->flatMap(fn (Member $member) => $member->votes->where('wants', false)->pluck('movie_id'));
        $left = $movies->reject(fn (Title $movie) => $refused->contains($movie->id));
        $most = $left->max(fn (Title $movie) => count($fans[$movie->id] ?? []));

        return $left->filter(fn (Title $movie) => count($fans[$movie->id] ?? []) === $most)->values();
    }

    /**
     * @param  Collection<int, Member>  $members
     * @return array<int, string> Service names by member id
     */
    private function watchOn(Client $tmdb, Collection $members, Title $movie): array
    {
        $services = $tmdb->streamingServices([$movie->id])[$movie->id] ?? [];

        return $members->mapWithKeys(fn (Member $member) => [
            $member->id => $this->serviceNames($tmdb, $member, $services[$member->region] ?? []),
        ])->all();
    }

    /** @param  ?list<int>  $only */
    private function serviceNames(Client $tmdb, Member $member, ?array $only = null): string
    {
        return $tmdb->services($member->region)
            ->whereIn('id', $only === null ? $member->services : array_intersect($member->services, $only))
            ->map(fn (Service $service) => $service->name)
            ->implode(', ');
    }

    private function sessionKey(): string
    {
        return "member.{$this->room->id}";
    }

    private function member(): ?Member
    {
        $id = session($this->sessionKey());

        return $id ? $this->room->members()->whereKey($id)->first() : null;
    }

    /** @return Collection<int, Member> */
    private function members(): Collection
    {
        return $this->room->members()->with('votes')->orderBy('id')->get()->toBase();
    }

    /**
     * @param  Collection<int, Member>  $members
     * @return array{movies: Collection<int, Title>, more: bool}
     */
    private function matches(Matcher $matcher, Collection $members): array
    {
        return $matcher->find($members, $this->pages, $this->room->filters());
    }

    /**
     * @param  Collection<int, Member>  $members
     * @return array<int, list<Member>> Who wants to watch each movie, by movie id
     */
    private function fans(Collection $members): array
    {
        $fans = [];

        foreach ($members as $member) {
            foreach ($member->votes->where('wants', true) as $vote) {
                $fans[$vote->movie_id][] = $member;
            }
        }

        return $fans;
    }
}
