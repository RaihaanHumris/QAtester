<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to the login page before showing the dashboard', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/dashboard')->assertRedirect('/login');
});

it('authenticates a user and redirects to the dashboard', function () {
    $user = User::factory()->create([
        'email' => 'qa@example.com',
        'password' => 'safe-password',
    ]);

    $this->post('/login', [
        'email' => 'qa@example.com',
        'password' => 'safe-password',
        'remember' => '1',
    ])
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
    $this->get('/')->assertOk()->assertSee($user->name);
});

it('rejects invalid credentials with a generic message', function () {
    User::factory()->create(['email' => 'qa@example.com']);

    $this->from('/login')->post('/login', [
        'email' => 'qa@example.com',
        'password' => 'incorrect-password',
    ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors([
            'email' => 'Email atau password yang kamu masukkan tidak sesuai.',
        ]);

    $this->assertGuest();
});

it('invalidates the authenticated session on logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
    $this->get('/dashboard')->assertRedirect('/login');
});

it('limits repeated login attempts for the same email and IP', function () {
    foreach (range(1, 5) as $attempt) {
        $response = $this->from('/login')->post('/login', [
            'email' => 'qa@example.com',
            'password' => 'incorrect-password',
        ]);

        $response->assertRedirect('/login');
    }

    $this->from('/login')->post('/login', [
        'email' => 'qa@example.com',
        'password' => 'incorrect-password',
    ])->assertTooManyRequests();
});
