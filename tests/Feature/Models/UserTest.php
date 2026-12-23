<?php

use App\Enums\UserRole;
use App\Models\User;

it('guards the role attribute from mass assignment', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => UserRole::SUPER_ADMIN,
    ]);

    expect($user->role)->toBe(UserRole::USER)
        ->and($user->fresh()->role)->toBe(UserRole::USER);
});

it('assigns roles through factory states', function () {
    $admin = User::factory()->admin()->create();
    $superAdmin = User::factory()->superAdmin()->create();

    expect($admin->role)->toBe(UserRole::ADMIN)
        ->and($superAdmin->role)->toBe(UserRole::SUPER_ADMIN);
});
