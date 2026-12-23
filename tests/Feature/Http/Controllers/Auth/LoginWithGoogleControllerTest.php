<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;

it('redirects the user to Google', function () {
    Socialite::fake('google');

    $response = $this->get(route('auth.google.redirect'));

    $response->assertRedirect('https://socialite.fake/google/authorize');
});

it('creates a user and logs in through the Google callback', function () {
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'google-123',
        'name' => 'Google User',
        'email' => 'google@example.com',
    ]));

    $response = $this->get(route('auth.google.callback'));

    $response->assertRedirect(route('dashboard'));

    $user = User::where('email', 'google@example.com')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseHas('users', [
        'email' => 'google@example.com',
        'google_id' => 'google-123',
        'name' => 'Google User',
        'role' => UserRole::USER->value,
    ]);
    expect($user->email_verified_at)->not->toBeNull();
});

it('links the Google account to an existing user with the same email', function () {
    $user = User::factory()->admin()->create([
        'name' => 'Old Name',
        'email' => 'existing@example.com',
        'google_id' => null,
    ]);

    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'google-999',
        'name' => 'New Name',
        'email' => 'existing@example.com',
    ]));

    $response = $this->get(route('auth.google.callback'));

    $response->assertRedirect(route('dashboard'));

    $freshUser = $user->fresh();

    $this->assertAuthenticatedAs($user);
    expect(User::where('email', 'existing@example.com')->count())->toBe(1)
        ->and($freshUser->google_id)->toBe('google-999')
        ->and($freshUser->name)->toBe('New Name')
        ->and($freshUser->role)->toBe(UserRole::ADMIN);
});

it('redirects to login with an error when Google returns no email', function () {
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'google-no-email',
        'name' => 'No Email',
        'email' => '',
    ]));

    $response = $this->get(route('auth.google.callback'));

    $response->assertRedirect(route('login'))
        ->assertInertiaFlash('error', 'Email Google tidak tersedia.');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['google_id' => 'google-no-email']);
});

it('redirects to login with an error when Google authentication fails', function () {
    Socialite::fake('google', function (): never {
        throw new InvalidStateException;
    });

    $response = $this->get(route('auth.google.callback'));

    $response->assertRedirect(route('login'))
        ->assertInertiaFlash('error', 'Login dengan Google dibatalkan atau gagal.');
    $this->assertGuest();
    $this->assertDatabaseCount('users', 0);
});
