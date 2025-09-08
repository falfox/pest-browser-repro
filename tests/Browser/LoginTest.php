<?php

use App\Models\User;

use Pest\Browser\Playwright\Playwright;

Playwright::setTimeout(2000);

it('logs a user in via the login screen', function () {
    $user = User::factory()->create();

    $page = visit(route('login'));

    $page->fill('email', $user->email);
    $page->fill('password', 'password');
    $page->press('Log in');

    $this->assertAuthenticated();
    $page->assertUrlIs(route('dashboard'));
});

it('logs a user in when on()->desktop() is applied in a single method chain', function () {
    $user = User::factory()->create();

    $page = visit(route('login'))
        ->on()->desktop()
        ->fill('email', $user->email)
        ->fill('password', 'password')
        ->press('Log in');

    $this->assertAuthenticated();
    $page->assertUrlIs(route('dashboard'));
});

it('logs a user in when on()->desktop() is applied then reused later (non-chained)', function () {
    $user = User::factory()->create();

    $page = visit(route('login'))->on()->desktop();

    $page->fill('email', $user->email);
    $page->fill('password', 'password');
    $page->press('Log in');

    $this->assertAuthenticated();
    $page->assertUrlIs(route('dashboard'));
});
