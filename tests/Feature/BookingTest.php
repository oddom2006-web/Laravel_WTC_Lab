<?php

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();

    $this->admin = User::factory()->create(['role' => UserRole::Admin]);
    $this->owner = User::factory()->create(['role' => UserRole::PropertyOwner]);
    $this->customer = User::factory()->create();
    $this->roomType = RoomType::create(['owner_id' => $this->owner->id, 'title' => 'Deluxe', 'thumbnail' => 'room-1.jpg', 'price' => 50, 'accessories' => []]);
    $this->roomType->rooms()->create(['title' => '101', 'floor' => '1']);
    $this->dates = ['check_in' => today()->addDay()->toDateString(), 'check_out' => today()->addDays(3)->toDateString()];
    $this->book = fn () => $this->actingAs($this->customer)->post(route('bookings.store', $this->roomType), $this->dates);
});

function mailTo(User $user): int
{
    return Mail::queued(BookingMail::class, fn ($mail) => $mail->hasTo($user->email))->count();
}

test('a booking is saved and emails the customer and owner', function () {
    ($this->book)()->assertRedirect(route('bookings.index'));

    expect(Booking::sole())->status->toBe(BookingStatus::Pending)->total_price->toEqual(100)
        ->and(mailTo($this->customer))->toBe(1)
        ->and(mailTo($this->owner))->toBe(1);
});

test('a second booking fails when no room is free', function () {
    ($this->book)();
    ($this->book)()->assertSessionHas('error');

    expect(Booking::count())->toBe(1);
});

test('the owner can approve or decline once, and the customer is emailed', function (string $status) {
    ($this->book)();
    $url = route('owner.bookings.update', Booking::sole());

    $this->actingAs($this->owner)->patch($url, ['status' => $status])->assertSessionHas('success');
    $this->actingAs($this->owner)->patch($url, ['status' => $status])->assertSessionHas('error');

    expect(Booking::sole()->status->value)->toBe($status)->and(mailTo($this->customer))->toBe(2);
})->with(['approved', 'declined']);

test('cancelling emails the owner and admin', function () {
    ($this->book)();
    $this->actingAs($this->customer)->patch(route('bookings.cancel', Booking::sole()))->assertSessionHas('success');

    expect(Booking::sole()->status)->toBe(BookingStatus::Cancelled)
        ->and(mailTo($this->owner))->toBe(2)
        ->and(mailTo($this->admin))->toBe(1);
});

test('people cannot touch bookings that are not theirs', function () {
    ($this->book)();
    $booking = Booking::sole();
    $otherOwner = User::factory()->create(['role' => UserRole::PropertyOwner]);

    $this->actingAs($otherOwner)->patch(route('owner.bookings.update', $booking), ['status' => 'approved'])->assertForbidden();
    $this->actingAs(User::factory()->create())->patch(route('bookings.cancel', $booking))->assertForbidden();
    $this->actingAs($this->customer)->get(route('admin.bookings'))->assertForbidden();
    $this->actingAs($this->customer)->get(route('services.index'))->assertForbidden();
});

test('nobody can register as admin', function () {
    $this->post(route('register'), ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin'])
        ->assertSessionHasErrors('role');
});

test('each role can log in and open its page', function () {
    foreach ([$this->admin, $this->owner, $this->customer] as $user) {
        ($this->book)();
        auth()->logout();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect('/home');
        $this->followingRedirects()->get('/home')->assertOk();
        auth()->logout();
    }

    $this->get(route('register'))->assertOk();
    $this->actingAs($this->customer)->get(route('bookings.create', $this->roomType))->assertOk();
    $this->get(route('pages.rooms'))->assertOk()->assertSee('Book Now');
});

test('the homepage and booking page lead to a real booking', function () {
    $this->get('/')->assertOk()->assertSee('Deluxe')->assertSee(route('pages.booking'));

    $search = route('pages.booking', [...$this->dates, 'adults' => 2, 'children' => 1]);
    $this->get($search)->assertOk()->assertSee('1 room(s) free');

    $this->actingAs($this->customer)->post(route('bookings.store', $this->roomType), [...$this->dates, 'adults' => 2, 'children' => 1]);
    expect(Booking::sole())->adults->toBe(2)->children->toBe(1);

    $this->get($search)->assertSee('No rooms are free');
    $this->get(route('pages.booking', ['check_in' => 'bad']))->assertOk();
});
