<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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

    public function mine(Request $request)
    {
        return redirect(route('profile.edit').'#messages');
    }
}
