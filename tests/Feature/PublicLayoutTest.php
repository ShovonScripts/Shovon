<?php

use Illuminate\Support\Facades\File;

it('renders the public home page as server-rendered Blade without Inertia', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Skip to main content')
        ->assertSee('Johirul Islam Shovon')
        ->assertSee('Full-Stack Digital Professional')
        ->assertDontSee('data-page=');
});

it('renders the styleguide in testing environment without skill percentages', function () {
    $response = $this->get('/_styleguide');

    $response->assertOk()
        ->assertSee('Google Material Design System')
        ->assertSee('Sample Project A')
        ->assertSee('Working knowledge (1 of 4)')
        ->assertDontSee('100%')
        ->assertDontSee('75%');
});

it('returns 404 for the styleguide in production environment', function () {
    $original = app()->environment();
    app()->detectEnvironment(fn () => 'production');

    try {
        $this->get('/_styleguide')->assertNotFound();
    } finally {
        app()->detectEnvironment(fn () => $original);
    }
});

it('contains no raw hex colour codes in public Blade templates or components', function () {
    $files = collect([
        ...File::allFiles(resource_path('views/public')),
        ...File::allFiles(resource_path('views/components/public')),
    ]);

    expect($files)->not->toBeEmpty();

    foreach ($files as $file) {
        $contents = File::get($file->getPathname());
        expect(preg_match('/#[0-9a-fA-F]{3,6}\b/', $contents))->toBe(
            0,
            "Found raw hex colour in {$file->getRelativePathname()}"
        );
    }
});

it('supports light and dark appearance cookies without system mode', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Switch to dark mode')
        ->assertDontSee('class="dark"', false);

    $this->withUnencryptedCookie('appearance', 'dark')
        ->get('/')
        ->assertOk()
        ->assertSee('class="dark"', false);

    $this->withUnencryptedCookie('appearance', 'system')
        ->get('/')
        ->assertOk()
        ->assertDontSee('class="dark"', false);
});
