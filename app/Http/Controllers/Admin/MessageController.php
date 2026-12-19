<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        if (! in_array($status, ['pending', 'answered', 'all', 'archived'], true)) {
            $status = 'pending';
        }

        $messages = ContactMessage::query()
            ->with('user')
            ->when(
                $status === 'archived',
                fn ($q) => $q->whereNotNull('archived_at'),
                fn ($q) => $q->whereNull('archived_at')
            )
            ->when($status === 'pending', fn ($q) => $q->whereNull('replied_at'))
            ->when($status === 'answered', fn ($q) => $q->whereNotNull('replied_at'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $live = fn () => ContactMessage::whereNull('archived_at');

        $counts = [
            'pending' => $live()->whereNull('replied_at')->count(),
            'answered' => $live()->whereNotNull('replied_at')->count(),
            'all' => $live()->count(),
            'archived' => ContactMessage::whereNotNull('archived_at')->count(),
        ];

        return view('admin.messages.index', compact('messages', 'status', 'counts'));
    }

    public function show(ContactMessage $message)
    {
        if (Schema::hasColumn('contact_messages', 'read_at') && ! $message->read_at) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', ['item' => $message->load('user')]);
    }

    public function reply(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'reply' => ['required', 'string', 'min:2', 'max:3000'],
        ]);

        $message->update(['reply' => $data['reply'], 'replied_at' => now()]);

        if (Schema::hasColumn('contact_messages', 'read_at')) {
            $message->forceFill(['read_at' => $message->read_at ?? now()])->save();
        }

        return redirect()->route('admin.messages.show', $message)
            ->with('toast', ['type' => 'success', 'message' => 'پاسخ ثبت شد.']);
    }

    /** آرشیو / بازگردانی پیام (چیزی پاک نمی‌شود). */
    public function archive(ContactMessage $message): RedirectResponse
    {
        $archiving = $message->archived_at === null;
        $message->forceFill(['archived_at' => $archiving ? now() : null])->save();

        return back()->with('toast', [
            'type' => 'success',
            'message' => $archiving ? 'پیام به آرشیو رفت.' : 'پیام از آرشیو برگشت.',
        ]);
    }
}
