<?php

namespace App\Http\Controllers\Public;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\NewContactMessageNotification;
use App\Support\TelegramNotifier;
use App\ViewModels\ProfileViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class ContactController extends Controller
{
    public function show(): View
    {
        $profile = Profile::query()
            ->with([
                'socialLinks' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();

        return view('public.contact', [
            'profile' => ProfileViewModel::fromModel($profile),
            'formLoadedAt' => Crypt::encryptString((string) now()->timestamp),
            'contactEnabled' => (bool) (SiteSetting::getValue('system_settings', [])['contact_form_enabled'] ?? true),
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        if ((SiteSetting::getValue('system_settings', [])['contact_form_enabled'] ?? true) === false) {
            return back()->with('status', 'The contact form is temporarily paused. Please reach out via email.');
        }

        $validated = $request->validated();

        $isSpam = $this->looksLikeSpam(
            $validated['website'] ?? null,
            $validated['form_loaded_at'] ?? null
        );

        $message = ContactMessage::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'status' => $isSpam ? 'spam' : 'new',
            'ip_hash' => ContactMessage::hashIp($request->ip()),
        ]);

        if (! $isSpam) {
            $owner = User::query()
                ->whereHas('roles', fn ($q) => $q->where('name', RoleName::Owner->value))
                ->first();

            $owner?->notify(new NewContactMessageNotification($message));

            app()->terminating(function () use ($message, $request): void {
                app(TelegramNotifier::class)->sendContactMessage($message, $request);
            });
        }

        return back()->with('status', 'Thank you for reaching out. Your message has been received.');
    }

    private function looksLikeSpam(?string $honeypot, ?string $encryptedTimestamp): bool
    {
        if (is_string($honeypot) && trim($honeypot) !== '') {
            return true;
        }

        if (! is_string($encryptedTimestamp) || $encryptedTimestamp === '') {
            return true;
        }

        try {
            $loadedAt = (int) Crypt::decryptString($encryptedTimestamp);
        } catch (Throwable) {
            return true;
        }

        // Minimum fill time: 3 seconds (per docs/11-security-privacy.md)
        return (now()->timestamp - $loadedAt) < 3;
    }
}
