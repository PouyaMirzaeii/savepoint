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
            return redirect()->route('contact');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')
            ->with('toast', ['type' => 'success', 'message' => __('Your message was sent. Thank you!')]);
    }
}
