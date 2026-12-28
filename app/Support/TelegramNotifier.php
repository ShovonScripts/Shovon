<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class TelegramNotifier
{
    public function isConfigured(): bool
    {
        return filled(config('services.telegram.bot_token'))
            && filled(config('services.telegram.chat_id'));
    }

    public function sendVisitNotification(Request $request, string $path, ?string $referrerDomain = null): bool
    {
        if (! (bool) config('services.telegram.notify_visits', true) || ! $this->isConfigured()) {
            return false;
        }

        $lines = [
            "👀 New Visit — {$request->getHost()}",
            "Page: {$path}",
            'Referrer: '.($referrerDomain ?? 'Direct'),
            'IP: '.($request->ip() ?? 'unknown'),
            'Device: '.$this->summarizeUserAgent((string) $request->userAgent()),
            'Time: '.$this->formattedTime(),
        ];

        return $this->sendMessage(implode("\n", $lines));
    }

    public function sendContactMessage(ContactMessage $message, ?Request $request = null): bool
    {
        if (! (bool) config('services.telegram.notify_contact', true) || ! $this->isConfigured()) {
            return false;
        }

        $lines = [
            '✉️ New Contact Message',
            "From: {$message->name} <{$message->email}>",
        ];

        if (filled($message->company)) {
            $lines[] = "Company: {$message->company}";
        }

        if (filled($message->subject)) {
            $lines[] = "Subject: {$message->subject}";
        }

        $lines[] = '';
        $lines[] = Str::limit(trim($message->message), 2500);
        $lines[] = '';

        if ($request) {
            $lines[] = 'IP: '.($request->ip() ?? 'unknown');
            $lines[] = 'Device: '.$this->summarizeUserAgent((string) $request->userAgent());
        }

        $lines[] = 'Time: '.$this->formattedTime();

        return $this->sendMessage(implode("\n", $lines));
    }

    public function sendResumeDownload(ResumeVariant $variant, ResumeVersion $version, Request $request): bool
    {
        if (! (bool) config('services.telegram.notify_downloads', true) || ! $this->isConfigured()) {
            return false;
        }

        $lines = [
            '📄 Resume Downloaded',
            "Variant: {$variant->name}",
            "Version: v{$version->version}",
            'IP: '.($request->ip() ?? 'unknown'),
            'Device: '.$this->summarizeUserAgent((string) $request->userAgent()),
            'Time: '.$this->formattedTime(),
        ];

        return $this->sendMessage(implode("\n", $lines));
    }

    public function sendAuthEvent(string $event, string $email, ?Request $request = null): bool
    {
        if (! (bool) config('services.telegram.notify_auth', true) || ! $this->isConfigured()) {
            return false;
        }

        $header = match ($event) {
            'login' => '🔐 Admin Sign-In',
            'login_failed' => '🚨 Failed Sign-In Attempt',
            'logout' => '👋 Admin Sign-Out',
            default => "🔔 Auth Event: {$event}",
        };

        $lines = [
            $header,
            'Email: '.($email !== '' ? $email : 'unknown'),
            'IP: '.($request?->ip() ?? 'unknown'),
        ];

        if ($request && $event !== 'logout') {
            $lines[] = 'Device: '.$this->summarizeUserAgent((string) $request->userAgent());
        }

        $lines[] = 'Time: '.$this->formattedTime();

        return $this->sendMessage(implode("\n", $lines));
    }

    public function sendBackupStatus(bool $succeeded, ?string $disk, string $message): bool
    {
        if (! (bool) config('services.telegram.notify_backups', true) || ! $this->isConfigured()) {
            return false;
        }

        $lines = [
            $succeeded ? '💾 Backup Succeeded' : '❌ Backup Failed',
            'Disk: '.($disk ?? 'unknown'),
            'Details: '.Str::limit($message, 500),
            'Time: '.$this->formattedTime(),
        ];

        return $this->sendMessage(implode("\n", $lines));
    }

    public function sendMessage(string $text): bool
    {
        $token = (string) config('services.telegram.bot_token', '');
        $chatId = (string) config('services.telegram.chat_id', '');

        if ($token === '' || $chatId === '') {
            return false;
        }

        try {
            $response = Http::timeout(3)
                ->asForm()
                ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => Str::limit($text, 4000),
                    'disable_web_page_preview' => true,
                ]);

            if (! $response->successful()) {
                Log::warning('Telegram notification failed', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('Telegram notification exception', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function formattedTime(): string
    {
        return now()->timezone('Asia/Dhaka')->format('Y-m-d H:i:s').' BST';
    }

    private function summarizeUserAgent(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown';
        }

        $device = preg_match('/mobile|android|iphone|ipad/i', $userAgent) ? 'Mobile' : 'Desktop';

        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'OPR/'), str_contains($userAgent, 'Opera') => 'Opera',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => 'Browser',
        };

        return "{$device} / {$browser}";
    }
}
