<?php

namespace Tests\Feature;

use App\Livewire\WatchRoom;
use App\Models\Member;
use App\Models\Room;
use App\Tmdb\Client;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class RoomsTest extends TestCase
{
    private const NETFLIX = 8;

    private const HBO = 1899;

    protected function setUp(): void
    {
        parent::setUp();

        $offers = fn (array $countries) => Http::response(['results' => array_map(
            fn (array $ids) => ['flatrate' => array_map(fn (int $id) => ['provider_id' => $id], $ids)], $countries,
        )]);

        $this->fakeTmdb([
            '*/watch/providers/movie*' => Http::response(['results' => [
                ['provider_id' => self::HBO, 'provider_name' => 'HBO Max', 'display_priorities' => ['US' => 2, 'SE' => 2]],
                ['provider_id' => self::NETFLIX, 'provider_name' => 'Netflix', 'display_priorities' => ['US' => 1, 'SE' => 1]],
            ]]),
            // Sweden has the smaller catalogue
            '*/discover/movie*' => fn (Request $request) => Http::response($request->data()['watch_region'] === 'SE'
                ? ['total_results' => 3, 'total_pages' => 1, 'results' => [
                    $this->movie(['id' => 1, 'title' => 'On Netflix Everywhere']),
                    $this->movie(['id' => 2, 'title' => 'Only In Sweden']),
                    $this->movie(['id' => 3, 'title' => 'On HBO In The US']),
                ]]
                : ['total_results' => 500, 'total_pages' => 25, 'results' => [$this->movie(['id' => 9, 'title' => 'Only In The US'])]]),
            '*/movie/1/watch/providers*' => $offers(['SE' => [self::NETFLIX], 'US' => [self::NETFLIX]]),
            '*/movie/2/watch/providers*' => $offers(['SE' => [self::NETFLIX]]),
            '*/movie/3/watch/providers*' => $offers(['SE' => [self::NETFLIX], 'US' => [self::HBO]]),
        ]);
    }

    private function addFriend(Room $room): void
    {
        $room->members()->create(['name' => 'Friend', 'region' => 'SE', 'services' => [self::NETFLIX]]);
    }

    public function test_anyone_can_open_a_room(): void
    {
        $response = $this->post('/rooms');
        $room = Room::sole();

        $response->assertRedirect(route('rooms.show', $room));
        $this->get(route('rooms.show', $room))->assertOk()->assertSee(['Join the room', 'noindex'])->assertSeeInOrder(['Netflix', 'HBO Max']);
    }

    public function test_it_shows_only_movies_everyone_can_stream(): void
    {
        $room = Room::open();
        $this->addFriend($room);

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set('name', 'Me')
            ->set('region', 'US')
            ->set('services', [(string) self::NETFLIX])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee(['Friend', 'Sweden', 'On Netflix Everywhere'])
            ->assertDontSee(['Only In Sweden', 'On HBO In The US', 'Only In The US']);
    }

    public function test_adding_a_service_adds_movies(): void
    {
        $room = Room::open();
        $this->addFriend($room);

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => 'Me', 'region' => 'US', 'services' => [self::NETFLIX]])
            ->call('save')
            ->call('edit')
            ->assertSet('name', 'Me')
            ->set('services', [self::NETFLIX, self::HBO])
            ->call('save')
            ->assertSee(['On Netflix Everywhere', 'On HBO In The US'])
            ->assertDontSee('Only In Sweden');

        $this->assertSame(2, $room->members()->count());
    }

    public function test_a_movie_that_cannot_be_checked_is_left_out(): void
    {
        Http::fake(['*/movie/50/watch/providers*' => Http::response(status: 500)]);

        $this->assertSame([1], array_keys(app(Client::class)->streamingServices([1, 50])));
    }

    /** Me in the US and a friend in Sweden, both on every service, so movies 1 and 3 match. */
    private function joinedRoom(): Testable
    {
        $room = Room::open();
        $this->addFriend($room);

        return Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => 'Me', 'region' => 'US', 'services' => [self::NETFLIX, self::HBO]])
            ->call('save');
    }

    private function friendVotes(int $movie, bool $wants): void
    {
        Member::query()->where('name', 'Friend')->sole()->votes()->create(['movie_id' => $movie, 'wants' => $wants]);
    }

    public function test_the_room_hears_about_it_when_everyone_agrees(): void
    {
        $room = $this->joinedRoom();
        $this->friendVotes(1, true);

        $room->call('rate', 1, false)
            ->assertDontSee('You all want to watch')
            ->call('rate', 1, true)
            ->assertSeeInOrder(['You all want to watch', 'On Netflix Everywhere', 'Friend on Netflix', 'Me on Netflix'])
            ->call('unrate', 1)
            ->assertDontSee('You all want to watch');
    }

    public function test_you_cannot_vote_for_a_movie_that_does_not_match(): void
    {
        $this->joinedRoom()->call('rate', 2, true);

        $this->assertDatabaseEmpty('votes');
    }

    public function test_only_members_can_change_the_room(): void
    {
        $room = Room::open();
        $this->addFriend($room);

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->call('rate', 1, true)
            ->call('setMood', 'scare')
            ->call('settle');

        $this->assertDatabaseEmpty('votes');
        $this->assertNull($room->refresh()->mood);
        $this->assertNull($room->pick);
    }

    public function test_settling_never_picks_something_that_was_turned_down(): void
    {
        $room = $this->joinedRoom();
        $this->friendVotes(1, false);

        $room->call('rate', 1, true)
            ->call('settle')
            ->assertSeeInOrder(['Tonight', 'On HBO In The US'])
            ->call('clearPick')
            ->assertDontSee('Tonight you');
    }

    public function test_picking_another_gives_a_different_movie(): void
    {
        $room = $this->joinedRoom()->call('settle');
        $first = Room::sole()->pick;
        $room->call('settle');

        $this->assertNotSame($first, Room::sole()->pick);
    }

    public function test_mood_and_time_narrow_the_search(): void
    {
        $this->joinedRoom()->call('setMood', 'scare')->call('setMinutes', 90)->call('setMinutes', 90);

        Http::assertSent(fn (Request $request) => ($request->data()['with_genres'] ?? null) === '27'
            && ($request->data()['with_runtime.lte'] ?? null) === '90');
    }

    public function test_unknown_moods_and_times_are_ignored(): void
    {
        $this->joinedRoom()->call('setMood', 'nonsense')->call('setMinutes', 7)->assertOk();

        $this->assertSame([], Room::sole()->filters());
    }

    public function test_everyone_gets_their_own_color(): void
    {
        $room = Room::open();
        $details = ['name' => 'A', 'region' => 'US', 'services' => [self::NETFLIX]];
        [$first, $second] = [$room->join($details), $room->join($details)];
        $first->delete();

        $this->assertSame([0, 1, 0], [$first->color, $second->color, $room->join($details)->color]);
    }

    public function test_details_are_validated(): void
    {
        $room = Room::open();

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => '  ', 'region' => 'XX'])
            ->call('save')
            ->assertHasErrors(['name', 'region'])
            ->set(['name' => 'Me', 'region' => 'US'])
            ->call('save')
            ->assertHasErrors('services')
            ->set('services', [12345])
            ->call('save')
            ->assertHasErrors('services.0');

        $this->assertDatabaseEmpty('members');
    }

    public function test_a_room_has_a_member_limit(): void
    {
        $room = Room::open();
        for ($i = 0; $i < Room::MAX_MEMBERS; $i++) {
            $this->addFriend($room);
        }

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => 'Me', 'region' => 'US', 'services' => [self::NETFLIX]])
            ->call('save')
            ->assertSee('This room is full.');
    }

    public function test_leaving_removes_your_votes(): void
    {
        $room = Room::open();
        $this->addFriend($room);

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => 'Me', 'region' => 'US', 'services' => [self::NETFLIX]])
            ->call('save')
            ->call('rate', 1, true)
            ->call('leave')
            ->assertSee('Join the room');

        $this->assertDatabaseEmpty('votes');
        $this->assertSame(1, $room->members()->count());
    }

    public function test_expired_rooms_close_and_get_deleted(): void
    {
        $room = Room::open();
        $this->addFriend($room);
        $this->travel(Room::DAYS + 1)->days();

        $this->get(route('rooms.show', $room))->assertNotFound();

        Room::open();
        $this->assertModelMissing($room);
        $this->assertDatabaseEmpty('members');
    }
}
