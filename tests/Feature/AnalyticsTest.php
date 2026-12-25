<?php

use App\Models\PageViewDaily;
use App\Models\ReferrerDaily;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('counts anonymous public page views and external referrer domain only', function () {
    $this->withHeaders([
        'User-Agent' => 'Mozilla/5.0',
        'Referer' => 'https://example.org/some/private/path?token=secret',
    ])->get('/')->assertOk();

    $view = PageViewDaily::query()->firstOrFail();
    expect($view->path)->toBe('/');
    expect($view->views)->toBe(1);

    $ref = ReferrerDaily::query()->firstOrFail();
    expect($ref->referrer_domain)->toBe('example.org');
});

it('excludes bots and signed-in users from page view counts', function () {
    $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/')->assertOk();

    $owner = User::factory()->withTwoFactor()->owner()->create();
    $this->actingAs($owner)->get('/')->assertOk();

    expect(PageViewDaily::query()->count())->toBe(0);
});

it('restricts analytics dashboard to owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->get('/control/insights/analytics')->assertRedirect('/login');
    $this->actingAs($editor)->get('/control/insights/analytics')->assertForbidden();

    $this->actingAs($owner)
        ->get('/control/insights/analytics?days=90')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/insights/Analytics')
            ->where('days', 90)
        );
});
