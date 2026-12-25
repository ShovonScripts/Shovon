<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('serves accessible landmarks, skip link, and single h1 on core public pages without Inertia bundle', function (string $uri) {
    $response = $this->get($uri);

    $response->assertOk()
        ->assertSee('Skip to main content')
        ->assertSee('id="main-content"', false)
        ->assertSee('<h1', false)
        ->assertDontSee('data-page=', false);
})->with([
    '/',
    '/about',
    '/expertise',
    '/experience',
    '/projects',
    '/resume',
    '/contact',
]);
