<?php

namespace Tests\Feature;

use App\Livewire\WatchRoom;
use App\Models\Room;
use App\Tmdb\Client;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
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
        $this->get('/rooms')->assertOk()->assertSee('Open a room');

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

    public function test_voting(): void
    {
        $room = Room::open();
        $this->addFriend($room);
        $room->members()->sole()->votes()->create(['movie_id' => 1]);

        Livewire::test(WatchRoom::class, ['room' => $room])
            ->set(['name' => 'Me', 'region' => 'US', 'services' => [self::NETFLIX]])
            ->call('save')
            ->assertSee(['Top picks', 'Vote (1)'])
            ->call('vote', 1)
            ->assertSee(['Everyone wants this', 'Voted (2)'])
            ->call('vote', 1)
            ->assertDontSee('Everyone wants this')
            ->call('vote', 2);

        $this->assertDatabaseCount('votes', 1);
    }

    public function test_only_members_can_vote(): void
    {
        $room = Room::open();
        $this->addFriend($room);

        Livewire::test(WatchRoom::class, ['room' => $room])->call('vote', 1);

        $this->assertDatabaseEmpty('votes');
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
            ->call('vote', 1)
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
