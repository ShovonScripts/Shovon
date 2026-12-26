<?php

use App\Enums\Visibility;
use App\Models\Document;
use App\Models\NavigationItem;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('returns 404 for /now when unpublished and renders safe markdown once published', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();

    $this->get('/now')->assertNotFound();

    $this->actingAs($owner)
        ->put('/control/content/now', [
            'title' => 'Right now',
            'body_markdown' => "Building **SHOVON**.\n\n<script>alert(1)</script>",
            'is_published' => true,
        ])
        ->assertRedirect();

    $this->get('/now')
        ->assertOk()
        ->assertSee('Right now')
        ->assertSee('<strong>SHOVON</strong>', false)
        ->assertDontSee('<script>', false);
});

it('manages navigation items and restricts delete to owner', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->actingAs($editor)
        ->post('/control/content/navigation', [
            'location' => 'header',
            'label' => 'Now',
            'url' => '/now',
        ])
        ->assertRedirect();

    $item = NavigationItem::query()->firstOrFail();

    $this->actingAs($editor)
        ->delete("/control/content/navigation/{$item->id}")
        ->assertForbidden();

    $this->actingAs($owner)
        ->delete("/control/content/navigation/{$item->id}")
        ->assertRedirect();

    expect(NavigationItem::query()->whereKey($item->id)->exists())->toBeFalse();
});

it('uploads documents privately to local disk and blocks guests from downloading', function () {
    Storage::fake('local');

    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create();

    $file = UploadedFile::fake()->create('degree.pdf', 120, 'application/pdf');

    $this->actingAs($owner)
        ->post('/control/content/documents', [
            'title' => 'Degree Certificate',
            'type' => 'certificate',
            'file' => $file,
        ])
        ->assertRedirect();

    $doc = Document::query()->firstOrFail();
    expect($doc->visibility)->toBe(Visibility::Private);
    Storage::disk('local')->assertExists($doc->file_path);

    auth()->logout();
    $this->get("/control/content/documents/{$doc->id}/download")->assertRedirect('/login');

    $editor = User::factory()->withTwoFactor()->editor()->create();
    $this->actingAs($editor)
        ->get("/control/content/documents/{$doc->id}/download")
        ->assertForbidden();

    $this->actingAs($owner)
        ->get("/control/content/documents/{$doc->id}/download")
        ->assertOk();
});
