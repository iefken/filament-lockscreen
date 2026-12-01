<?php

use lockscreen\FilamentLockscreen\Tests\Fixtures\User;

function createUser(): User
{
    return User::query()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
}

it('shows the lockscreen while the session is locked', function (): void {
    $this->actingAs(createUser())
        ->withSession(['lockscreen' => true])
        ->get('/admin/screen/lock')
        ->assertOk();
});

it('redirects a guest to the login page of the default panel', function (): void {
    $this->get('/admin/screen/lock')
        ->assertRedirect(filament()->getPanel('admin')->getLoginUrl());
});

it('redirects a guest to the login page of the panel they are on', function (): void {
    $this->get('/staff/screen/lock')
        ->assertRedirect(filament()->getPanel('staff')->getLoginUrl());
});

it('redirects to the panel when the session was never locked', function (): void {
    $this->actingAs(createUser())
        ->get('/admin/screen/lock')
        ->assertRedirect('/admin');
});

it('redirects to the panel when the session has been unlocked', function (): void {
    // After a successful unlock, sessionRegenerate() stores lockscreen = false.
    $this->actingAs(createUser())
        ->withSession(['lockscreen' => false])
        ->get('/admin/screen/lock')
        ->assertRedirect('/admin');
});
