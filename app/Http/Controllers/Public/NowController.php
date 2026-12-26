<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class NowController extends Controller
{
    public function __invoke(): View
    {
        $now = SiteSetting::getValue('now_page');

        abort_unless(! empty($now['is_published']), 404);

        $html = Str::markdown((string) ($now['body_markdown'] ?? ''), [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $updatedAt = null;
        if (! empty($now['updated_at'])) {
            try {
                $updatedAt = Carbon::parse((string) $now['updated_at'])
                    ->timezone('Asia/Dhaka')
                    ->format('M j, Y');
            } catch (\Throwable) {
                $updatedAt = null;
            }
        }

        return view('public.now', [
            'title' => (string) ($now['title'] ?? 'What I am doing now'),
            'bodyHtml' => $html,
            'updatedAt' => $updatedAt,
        ]);
    }
}
