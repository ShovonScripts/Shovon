<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

        $host = $request->getHost();
        $ip = $request->ip() ?? 'unknown';
        $userAgent = $this->summarizeUserAgent((string) $request->userAgent());
        $time = now()->format('Y-m-d H:i:s T');

        $lines = [
            "New visit on {$host}",
            "Page: {$path}",
            'Referrer: '.($referrerDomain ?? 'Direct'),
            "IP: {$ip}",
            "Device: {$userAgent}",
            "Time: {$time}",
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
                    'text' => $text,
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
