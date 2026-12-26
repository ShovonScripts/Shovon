<?php

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\User;
use App\Notifications\NewContactMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders /contact and stores a valid message with hashed ip and queued notification', function () {
    Notification::fake();

    $owner = User::factory()->withTwoFactor()->owner()->create();
    Profile::factory()->for($owner)->create(['public_email' => 'owner@example.test']);

    $this->get('/contact')
        ->assertOk()
        ->assertSee('Start a conversation')
        ->assertSee('owner@example.test');

    $loadedAt = Crypt::encryptString((string) now()->subSeconds(10)->timestamp);

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.42'])
        ->post('/contact', [
            'name' => 'Sample Recruiter',
            'email' => 'recruiter@example.test',
            'company' => 'Sample Tech Ltd',
            'subject' => 'Senior Developer Role',
            'message' => 'We would like to discuss a full-stack role with you.',
            'form_loaded_at' => $loadedAt,
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    $message = ContactMessage::query()->firstOrFail();
    expect($message->status)->toBe('new');
    expect($message->ip_hash)->not->toBe('203.0.113.42');
    expect($message->ip_hash)->toBe(ContactMessage::hashIp('203.0.113.42'));

    Notification::assertSentTo($owner, NewContactMessageNotification::class);
});

it('flags honeypot and too-fast submissions as spam without notifying owner', function () {
    Notification::fake();

    $owner = User::factory()->withTwoFactor()->owner()->create();

    // Honeypot filled
    $this->post('/contact', [
        'name' => 'Bot Name',
        'email' => 'bot@example.test',
        'message' => 'Automated promotional message text.',
        'website' => 'https://spam.example.test',
        'form_loaded_at' => Crypt::encryptString((string) now()->subSeconds(10)->timestamp),
    ])->assertRedirect();

    // Submitted immediately (< 3s)
    $this->post('/contact', [
        'name' => 'Fast Bot',
        'email' => 'fast@example.test',
        'message' => 'Submitted instantly without reading.',
        'form_loaded_at' => Crypt::encryptString((string) now()->timestamp),
    ])->assertRedirect();

    // Missing form_loaded_at timestamp
    $this->post('/contact', [
        'name' => 'Stripped Bot',
        'email' => 'stripped@example.test',
        'message' => 'Submitted with timing token stripped.',
    ])->assertRedirect();

    expect(ContactMessage::query()->where('status', 'spam')->count())->toBe(3);
    Notification::assertNothingSent();
});

it('rate limits contact submissions after five attempts per minute', function () {
    Notification::fake();
    $loadedAt = Crypt::encryptString((string) now()->subSeconds(10)->timestamp);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/contact', [
            'name' => "Sender {$i}",
            'email' => "sender{$i}@example.test",
            'message' => 'Hello, this is a legitimate test inquiry.',
            'form_loaded_at' => $loadedAt,
        ])->assertRedirect();
    }

    $this->post('/contact', [
        'name' => 'Sender 6',
        'email' => 'sender6@example.test',
        'message' => 'This sixth attempt should be rate limited.',
        'form_loaded_at' => $loadedAt,
    ])->assertStatus(429);
});

it('restricts inbox to owner and supports filtering, status changes, and deletion', function () {
    $owner = User::factory()->withTwoFactor()->owner()->create();
    $editor = User::factory()->withTwoFactor()->editor()->create();

    $this->get('/control/site/inbox')->assertRedirect('/login');
    $this->actingAs($editor)->get('/control/site/inbox')->assertForbidden();

    $msg = ContactMessage::query()->create([
        'name' => 'Hiring Manager',
        'email' => 'manager@example.test',
        'message' => 'Interested in your systems work.',
        'status' => 'new',
    ]);

    $this->actingAs($owner)
        ->get('/control')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('stats.unread_messages', 1)
        );

    $this->actingAs($owner)
        ->get('/control/site/inbox?status=new')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('control/site/Inbox')
            ->has('messages.data', 1)
            ->where('counts.new', 1)
        );

    $this->actingAs($owner)
        ->patch("/control/site/inbox/{$msg->id}", ['status' => 'read'])
        ->assertRedirect();

    expect($msg->fresh()->status)->toBe('read');

    $this->actingAs($owner)
        ->delete("/control/site/inbox/{$msg->id}")
        ->assertRedirect();

    expect(ContactMessage::query()->whereKey($msg->id)->exists())->toBeFalse();
});
