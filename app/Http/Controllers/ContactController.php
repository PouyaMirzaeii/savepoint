<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        // honeypot: ربات‌ها این فیلد مخفی را پر می‌کنند
        if ($request->filled('website')) {
            return back();
        }

        $user = $request->user();
        if ($user) {
            // کاربر واردشده: نام و ایمیل از خود حساب می‌آید
            $request->merge([
                'name' => $user->name ?? $user->username ?? 'کاربر',
                'email' => $user->email,
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create($data + ['user_id' => $user?->id]);

        $response = back()->with('toast', ['type' => 'success', 'message' => __('Your message was sent. Thank you!')]);

        return $request->input('tab') === 'messages' ? $response->withFragment('messages') : $response;
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $this->authorizeOwner($request, $message);

        $back = redirect(route('profile.edit').'#messages');

        if ($message->replied_at || $message->reply) {
            return $back->with('toast', ['type' => 'error', 'message' => 'این پیام پاسخ داده شده و دیگر قابل ویرایش نیست.']);
        }

        $validator = Validator::make($request->all(), [
            'edit_subject' => ['required', 'string', 'max:150'],
            'edit_message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [], ['edit_subject' => 'موضوع', 'edit_message' => 'متن پیام']);

        if ($validator->fails()) {
            return $back->withErrors($validator)->withInput();
        }

        $message->update([
            'subject' => $request->input('edit_subject'),
            'message' => $request->input('edit_message'),
        ]);

        // پیام ویرایش‌شده دوباره «خوانده‌نشده» می‌شود تا ادمین متوجه شود
        if (Schema::hasColumn('contact_messages', 'read_at')) {
            $message->forceFill(['read_at' => null])->save();
        }

        return $back->with('toast', ['type' => 'success', 'message' => 'پیام ویرایش شد.']);
    }

    public function destroy(Request $request, ContactMessage $message): RedirectResponse
    {
        $this->authorizeOwner($request, $message);

        // نسخه‌ی پیام قبل از حذف در لاگ می‌ماند تا در صورت لزوم قابل بازیابی باشد
        Log::info('contact message deleted by owner', $message->toArray());

        $message->delete();

        return redirect(route('profile.edit').'#messages')
            ->with('toast', ['type' => 'success', 'message' => 'پیام حذف شد.']);
    }

    public function mine(Request $request)
    {
        return redirect(route('profile.edit').'#messages');
    }

    private function authorizeOwner(Request $request, ContactMessage $message): void
    {
        abort_unless($message->user_id && $message->user_id == $request->user()->id, 403);
    }
}
