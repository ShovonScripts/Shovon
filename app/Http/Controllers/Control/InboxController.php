<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class InboxController extends Controller
{
    public function index(Request $request): Response
    {
        $statusFilter = $request->string('status')->toString() ?: 'all';
        if (! in_array($statusFilter, ['all', ...ContactMessage::STATUSES], true)) {
            $statusFilter = 'all';
        }

        $query = ContactMessage::query()->latest('id');
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $messages = $query
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ContactMessage $msg): array => [
                'id' => $msg->id,
                'name' => $msg->name,
                'email' => $msg->email,
                'company' => $msg->company,
                'subject' => $msg->subject,
                'message' => $msg->message,
                'status' => $msg->status,
                'created_at' => $msg->created_at?->timezone('Asia/Dhaka')->format('M j, Y H:i'),
            ]);

        $counts = [
            'all' => ContactMessage::query()->count(),
            'new' => ContactMessage::query()->where('status', 'new')->count(),
            'read' => ContactMessage::query()->where('status', 'read')->count(),
            'archived' => ContactMessage::query()->where('status', 'archived')->count(),
            'spam' => ContactMessage::query()->where('status', 'spam')->count(),
        ];

        return Inertia::render('control/site/Inbox', [
            'messages' => $messages,
            'counts' => $counts,
            'activeFilter' => $statusFilter,
            'status' => session('status'),
        ]);
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(ContactMessage::STATUSES)],
        ]);

        $contactMessage->update(['status' => $validated['status']]);

        return back()->with('status', "Message marked as {$validated['status']}.");
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return back()->with('status', 'Message deleted.');
    }
}
