<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function index(Request $request)
    {
        $open = Poll::open()->with('options')->latest()->get();
        $archived = Poll::archived()->with('options')->latest()->limit(12)->get();

        // [poll_id => option_id] برای رأی‌های کاربر فعلی
        $votes = $request->user()
            ? PollVote::where('user_id', $request->user()->id)
                ->whereIn('poll_id', $open->pluck('id')->merge($archived->pluck('id')))
                ->pluck('poll_option_id', 'poll_id')
            : collect();

        return view('polls.index', compact('open', 'archived', 'votes'));
    }

    public function vote(Request $request, Poll $poll): RedirectResponse
    {
        $user = $request->user();

        abort_if($user->is_banned, 403);
        abort_unless($poll->isOpen(), 403);

        $data = $request->validate(['option_id' => ['required', 'integer']]);
        $option = $poll->options()->whereKey($data['option_id'])->firstOrFail();

        $existing = PollVote::where('poll_id', $poll->id)->where('user_id', $user->id)->first();

        if ($existing) {
            if ((int) $existing->poll_option_id === (int) $option->id) {
                return back()->with('toast', ['type' => 'info', 'message' => __('You have already voted.')]);
            }

            DB::transaction(function () use ($existing, $option) {
                PollOption::whereKey($existing->poll_option_id)->where('votes_count', '>', 0)->toBase()->decrement('votes_count');
                PollOption::whereKey($option->id)->toBase()->increment('votes_count');
                $existing->forceFill(['poll_option_id' => $option->id])->save();
            });

            return back()->with('toast', ['type' => 'success', 'message' => __('Your vote was changed.')]);
        }

        try {
            DB::transaction(function () use ($poll, $option, $user) {
                PollVote::create([
                    'poll_id' => $poll->id,
                    'poll_option_id' => $option->id,
                    'user_id' => $user->id,
                ]);
                PollOption::whereKey($option->id)->toBase()->increment('votes_count');
                Poll::whereKey($poll->id)->toBase()->increment('votes_count');
            });
        } catch (UniqueConstraintViolationException) {
            return back()->with('toast', ['type' => 'info', 'message' => __('You have already voted.')]);
        }

        return back()->with('toast', ['type' => 'success', 'message' => __('Your vote was recorded.')]);
    }
}
