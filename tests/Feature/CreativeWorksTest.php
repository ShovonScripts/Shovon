<?php

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allow-lists only YouTube and Vimeo URLs for embeds', function () {
    expect(CreativeWork::resolveEmbedUrl('https://www.youtube.com/watch?v=dQw4w9WgXcQ'))
        ->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');
    expect(CreativeWork::resolveEmbedUrl('https://youtu.be/dQw4w9WgXcQ'))
        ->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');
    expect(CreativeWork::resolveEmbedUrl('https://vimeo.com/123456789'))
        ->toBe('https://player.vimeo.com/video/123456789');
    expect(CreativeWork::resolveEmbedUrl('https://evil.example.test/embed/12345'))
        ->toBeNull();
});

it('shows only permission-cleared published works on /creative', function () {
    $category = CreativeCategory::query()->create(['name' => 'Video', 'slug' => 'video']);

    CreativeWork::query()->create([
        'creative_category_id' => $category->id,
        'title' => 'Approved Brand Film',
        'slug' => 'approved-brand-film',
        'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
        'permission_status' => PermissionStatus::Granted->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    CreativeWork::query()->create([
        'creative_category_id' => $category->id,
        'title' => 'Pending Client Film',
        'slug' => 'pending-client-film',
        'permission_status' => PermissionStatus::Pending->value,
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->get('/creative')
        ->assertOk()
        ->assertSee('Approved Brand Film')
        ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ')
        ->assertDontSee('Pending Client Film');
});

it('blocks publishing creative works with pending permission or disallowed video hosts', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $category = CreativeCategory::query()->create(['name' => 'Design', 'slug' => 'design']);

    $this->actingAs($owner)
        ->post('/control/content/creative', [
            'creative_category_id' => $category->id,
            'title' => 'Pending Work',
            'permission_status' => PermissionStatus::Pending->value,
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
        ])
        ->assertSessionHasErrors('status');

    $this->actingAs($owner)
        ->post('/control/content/creative', [
            'creative_category_id' => $category->id,
            'title' => 'Bad Video Work',
            'video_url' => 'https://evil.example.test/video',
            'permission_status' => PermissionStatus::Granted->value,
            'status' => PublishStatus::Draft->value,
            'visibility' => Visibility::Private->value,
        ])
        ->assertSessionHasErrors('video_url');
});
