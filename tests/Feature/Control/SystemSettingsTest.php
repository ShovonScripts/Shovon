<?php

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('restricts system settings routes to owner', function () {
    $editor = User::factory()->editor()->create();

    $this->get('/control/system/settings')->assertRedirect('/login');
    $this->post('/control/system/settings', [])->assertRedirect('/login');
    $this->post('/control/system/settings/backup')->assertRedirect('/login');

    $this->actingAs($editor)->get('/control/system/settings')->assertForbidden();
    $this->actingAs($editor)->post('/control/system/settings', [])->assertForbidden();
    $this->actingAs($editor)->post('/control/system/settings/backup')->assertForbidden();
});

it('allows owner to update global system settings and applies them publicly', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)
        ->get('/control/system/settings')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/system/Settings')
            ->has('settings.site_name')
            ->has('environment.php_version')
        );

    $this->actingAs($owner)
        ->post('/control/system/settings', [
            'site_name' => 'SHOVON LAB',
            'footer_tagline' => 'Verified systems engineering portfolio.',
            'analytics_enabled' => false,
            'contact_form_enabled' => false,
            'force_noindex' => true,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->get('/')
        ->assertOk()
        ->assertSee('SHOVON LAB')
        ->assertSee('Verified systems engineering portfolio.')
        ->assertSee('name="robots" content="noindex, nofollow"', false);

    expect(DB::table('page_view_dailies')->count())->toBe(0);

    $this->get('/contact')
        ->assertOk()
        ->assertSee('The contact form is currently paused.');
});

it('allows owner to run and verify database backup from system settings', function () {
    Storage::fake('local');
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)
        ->post('/control/system/settings/backup')
        ->assertRedirect()
        ->assertSessionHas('status', 'Database backup created and verified.');

    $lastBackup = SiteSetting::getValue('last_backup');
    expect($lastBackup['status'])->toBe('ok')
        ->and(Storage::disk('local')->exists($lastBackup['path']))->toBeTrue();
});
