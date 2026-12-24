<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\LoginEvent;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LoginHistoryController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $status = (string) $request->string('status');

        $events = LoginEvent::query()
            ->when($status === 'succeeded', fn ($query) => $query->where('succeeded', true))
            ->when($status === 'failed', fn ($query) => $query->where('succeeded', false))
            ->latest('id')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (LoginEvent $event) => [
                'id' => $event->id,
                'email' => $event->email,
                'succeeded' => $event->succeeded,
                'ip' => $event->ip,
                'user_agent' => $event->user_agent,
                'created_at' => $event->created_at?->timezone('Asia/Dhaka')->format('Y-m-d H:i:s'),
            ]);

        return Inertia::render('control/system/LoginHistory', [
            'events' => $events,
            'filters' => [
                'status' => $status,
            ],
        ]);
    }
}
