<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $bookmarks = $user->bookmarkedArticles()->latest('bookmarks.created_at')->limit(30)->get();
        $likes = $user->likedArticles()->latest('article_likes.created_at')->limit(30)->get();
        $discussions = $user->discussions()->latest()->limit(20)->get();
        $messages = ContactMessage::where('user_id', $user->id)->latest()->get();

        $stats = [
            'bookmarks' => $user->bookmarkedArticles()->count(),
            'likes' => $user->likedArticles()->count(),
            'comments' => $user->comments()->count(),
            'discussions' => $user->discussions()->count() + $user->discussionReplies()->count(),
        ];

        return view('profile.edit', compact('user', 'bookmarks', 'likes', 'discussions', 'messages', 'stats'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'bio' => ['nullable', 'string', 'max:300'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return Redirect::to(route('profile.edit').'#settings')
            ->with('toast', ['type' => 'success', 'message' => 'تغییرات ذخیره شد.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
