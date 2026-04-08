<?php

use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

test('login screen can be rendered', function () {
    $response = get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create(['is_admin' => true]);

    $response = post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create(['is_admin' => true]);

    post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    assertGuest();
});

test('non admin users can not authenticate using the login screen', function () {
    $user = User::factory()->create(['is_admin' => false]);

    post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    assertGuest();
});

test('users can logout', function () {
    /** @var User $user */
    $user = User::factory()->create(['is_admin' => true]);

    $response = actingAs($user)->post('/logout');

    assertGuest();
    $response->assertRedirect('/');
});
