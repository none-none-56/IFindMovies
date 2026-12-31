<?php

namespace App\Livewire;

use App\Models\Member;
use App\Models\Room;
use App\Rooms\Matcher;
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

    public function vote(Matcher $matcher, int $movieId): void
    {
        $member = $this->member();

        if (! $member || ! $this->matches($matcher, $this->members())['movies']->contains('id', $movieId)) {
            return;
        }

        if (! $member->votes()->where('movie_id', $movieId)->delete()) {
            $member->votes()->createOrFirst(['movie_id' => $movieId]);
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

        return view('livewire.watch-room', [
            'member' => $member,
            'members' => $members,
            'choosing' => $choosing,
            'regions' => $regions,
            'available' => $choosing && isset($regions[$this->region]) ? $tmdb->services($this->region) : collect(),
            'serviceNames' => $members->mapWithKeys(fn (Member $other) => [$other->id => $tmdb->services($other->region)
                ->whereIn('id', $other->services)
                ->map(fn (Service $service) => $service->name)
                ->implode(', ')]),
            'matches' => $matches,
            'voters' => $voters = $this->voters($members),
            'favorites' => $matches ? $matches['movies']
                ->filter(fn (Title $movie) => isset($voters[$movie->id]))
                ->sortByDesc(fn (Title $movie) => count($voters[$movie->id])) : collect(),
        ]);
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
        return $matcher->find($members, $this->pages);
    }

    /**
     * @param  Collection<int, Member>  $members
     * @return array<int, list<string>> Names by movie id
     */
    private function voters(Collection $members): array
    {
        $voters = [];

        foreach ($members as $member) {
            foreach ($member->votes as $vote) {
                $voters[$vote->movie_id][] = $member->name;
            }
        }

        return $voters;
    }
}
