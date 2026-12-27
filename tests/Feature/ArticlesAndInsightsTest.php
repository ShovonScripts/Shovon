<?php

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders published markdown articles safely with raw HTML stripped', function () {
    $category = ArticleCategory::query()->create(['name' => 'Engineering', 'slug' => 'engineering']);

    $article = Article::query()->create([
        'article_category_id' => $category->id,
        'type' => 'article',
        'title' => 'Safe Markdown Note',
        'slug' => 'safe-markdown-note',
        'excerpt' => 'Short summary.',
        'body_markdown' => "## Heading\n\nSafe **bold** text.\n\n<script>alert('xss')</script>",
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subDay(),
    ]);

    $this->get('/insights')
        ->assertOk()
        ->assertSee('Safe Markdown Note');

    $this->get("/insights/{$article->slug}")
        ->assertOk()
        ->assertSee('<h2>Heading</h2>', false)
        ->assertSee('<strong>bold</strong>', false)
        ->assertDontSee('<script>', false);

    // Also appears in homepage insights section and sitemap
    $this->get('/')->assertOk()->assertSee('Safe Markdown Note');
    $this->get('/sitemap.xml')->assertOk()->assertSee("/insights/{$article->slug}");
});

it('hides draft and private articles from guests and enforces editor publish restriction', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();
    $category = ArticleCategory::query()->create(['name' => 'Notes', 'slug' => 'notes']);

    $draft = Article::query()->create([
        'article_category_id' => $category->id,
        'type' => 'note',
        'title' => 'Private Draft Note',
        'slug' => 'private-draft-note',
        'body_markdown' => 'Secret draft content.',
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $this->get('/insights')->assertOk()->assertDontSee('Private Draft Note');
    $this->get("/insights/{$draft->slug}")->assertNotFound();

    // Editor cannot publish or delete
    $this->actingAs($editor)
        ->put("/control/content/articles/{$draft->id}", [
            'article_category_id' => $category->id,
            'type' => 'note',
            'title' => 'Private Draft Note',
            'body_markdown' => 'Updated draft content.',
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
        ])
        ->assertSessionHasErrors('status');

    $this->actingAs($editor)
        ->delete("/control/content/articles/{$draft->id}")
        ->assertForbidden();

    // Owner can publish and delete
    $this->actingAs($owner)
        ->put("/control/content/articles/{$draft->id}", [
            'article_category_id' => $category->id,
            'type' => 'note',
            'title' => 'Now Public Note',
            'body_markdown' => 'Updated public content.',
            'status' => PublishStatus::Published->value,
            'visibility' => Visibility::Public->value,
        ])
        ->assertRedirect();

    expect($draft->fresh()->status)->toBe(PublishStatus::Published);

    $this->actingAs($owner)
        ->delete("/control/content/articles/{$draft->id}")
        ->assertRedirect();

    expect(Article::query()->whereKey($draft->id)->exists())->toBeFalse();
});

it('supports blog type, fenced code blocks, reading time, sanitized live preview, and draft article preview', function () {
    $owner = User::factory()->owner()->create();
    $guest = User::factory()->create();
    $category = ArticleCategory::query()->create(['name' => 'Guides', 'slug' => 'guides']);

    $this->post('/control/content/articles/preview-markdown', ['markdown' => '# Hello'])
        ->assertRedirect('/login');

    $this->actingAs($guest)
        ->postJson('/control/content/articles/preview-markdown', ['markdown' => '# Hello'])
        ->assertForbidden();

    $markdown = "## Building Clean PHP\n\n```php\n<?php\necho 'Hello';\n```\n\n<script>alert(1)</script>";

    $this->actingAs($owner)
        ->postJson('/control/content/articles/preview-markdown', ['markdown' => $markdown])
        ->assertOk()
        ->assertJsonStructure(['html']);

    $previewJson = $this->actingAs($owner)
        ->postJson('/control/content/articles/preview-markdown', ['markdown' => $markdown])
        ->json('html');

    expect($previewJson)
        ->toContain('<h2>Building Clean PHP</h2>')
        ->toContain('<code class="language-php">')
        ->not->toContain('<script>');

    $blog = Article::query()->create([
        'article_category_id' => $category->id,
        'type' => 'blog',
        'title' => 'Clean Code Guide',
        'slug' => 'clean-code-guide',
        'excerpt' => 'How to write clean PHP.',
        'body_markdown' => $markdown,
        'status' => PublishStatus::Draft->value,
        'visibility' => Visibility::Private->value,
    ]);

    $this->actingAs($owner)
        ->get("/control/preview/article/{$blog->id}")
        ->assertOk()
        ->assertSee('Preview mode')
        ->assertSee('Blog post')
        ->assertSee('min read')
        ->assertSee('language-php')
        ->assertDontSee('<script>', false);

    $blog->update([
        'status' => PublishStatus::Published->value,
        'visibility' => Visibility::Public->value,
        'published_at' => now()->subMinute(),
    ]);

    $this->get('/insights/clean-code-guide')
        ->assertOk()
        ->assertSee('Blog post')
        ->assertSee('1 min read')
        ->assertSee('data-markdown-prose')
        ->assertSee('<code class="language-php">', false)
        ->assertDontSee('<script>', false);
});
