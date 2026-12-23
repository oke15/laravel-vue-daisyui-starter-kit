<?php

use App\Enums\UserRole;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the dashboard for authenticated users', function () {
    $user = User::factory()->create([
        'name' => 'Ada Lovelace',
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('auth.user.name', 'Ada Lovelace')
            ->where('auth.user.role', UserRole::USER->value)
            ->missing('auth.user.google_id')
        );
});
