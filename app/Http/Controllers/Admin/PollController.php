<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PollController extends Controller
{
    public function index(Request $request)
    {
        $polls = Poll::query()
            ->with('creator')
            ->when(
                ! $request->user()->isAdmin(),
                fn ($query) => $query->where('user_id', $request->user()->id)
            )
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.polls.index', compact('polls'));
    }

    public function create()
    {
        return view('admin.polls.create', ['poll' => new Poll()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $poll = DB::transaction(function () use ($request, $data) {
            $poll = Poll::create([
                'user_id' => $request->user()->id,
                'question' => $data['question'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'],
                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
            ]);

            foreach ($data['options'] as $order => $row) {
                $label = trim($row['label'] ?? '');

                if ($label !== '') {
                    $poll->options()->create([
                        'label' => $label,
                        'sort_order' => $order,
                    ]);
                }
            }

            return $poll;
        });

        return redirect()->route('admin.polls.edit', $poll)
            ->with('toast', [
                'type' => 'success',
                'message' => __('Poll saved.'),
            ]);
    }

    public function edit(Request $request, Poll $poll)
    {
        $this->authorizePoll($request, $poll);
        $poll->load(['options', 'creator']);

        return view('admin.polls.edit', compact('poll'));
    }

    public function update(Request $request, Poll $poll): RedirectResponse
    {
        $this->authorizePoll($request, $poll);
        $data = $this->validated($request);

        DB::transaction(function () use ($poll, $data) {
            $poll->update([
                'question' => $data['question'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'],
                'starts_at' => $data['starts_at'] ?? null,
                'ends_at' => $data['ends_at'] ?? null,
            ]);

            $keptIds = [];

            foreach ($data['options'] as $order => $row) {
                $label = trim($row['label'] ?? '');
                $optionId = $row['id'] ?? null;

                if ($optionId) {
                    $option = PollOption::whereKey($optionId)->firstOrFail();
                    abort_unless($option->poll_id === $poll->id, 422);

                    if ($label === '') {
                        if ($option->votes_count > 0) {
                            $keptIds[] = $option->id;
                        } else {
                            $option->delete();
                        }

                        continue;
                    }

                    $option->update([
                        'label' => $label,
                        'sort_order' => $order,
                    ]);

                    $keptIds[] = $option->id;
                } elseif ($label !== '') {
                    $created = $poll->options()->create([
                        'label' => $label,
                        'sort_order' => $order,
                    ]);

                    $keptIds[] = $created->id;
                }
            }

            // گزینه‌های دارای رأی هرگز حذف نمی‌شوند.
            $poll->options()
                ->whereNotIn('id', $keptIds ?: [0])
                ->where('votes_count', 0)
                ->delete();

            if ($poll->options()->count() < 2) {
                throw ValidationException::withMessages([
                    'options' => __('A poll must have at least two options.'),
                ]);
            }
        });

        return redirect()->route('admin.polls.edit', $poll)
            ->with('toast', [
                'type' => 'success',
                'message' => __('Poll saved.'),
            ]);
    }

    public function toggle(Request $request, Poll $poll): RedirectResponse
    {
        $this->authorizePoll($request, $poll);

        $poll->update(['is_active' => ! $poll->is_active]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => $poll->is_active
                ? __('Poll reopened.')
                : __('Poll closed.'),
        ]);
    }

    public function destroy(Request $request, Poll $poll): RedirectResponse
    {
        $this->authorizePoll($request, $poll);

        if ($poll->votes_count > 0) {
            $poll->update(['is_active' => false]);
            $message = __('Poll has votes and was archived instead of deleted.');
        } else {
            $poll->delete();
            $message = __('Poll deleted.');
        }

        return redirect()->route('admin.polls.index')
            ->with('toast', [
                'type' => 'success',
                'message' => $message,
            ]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'options' => ['required', 'array', 'min:2', 'max:10'],
            'options.*.id' => ['nullable', 'integer', 'distinct'],
            'options.*.label' => ['nullable', 'string', 'max:120'],
        ]);

        $filledOptions = collect($data['options'])
            ->filter(fn ($option) => filled($option['label'] ?? null));

        if ($filledOptions->count() < 2) {
            throw ValidationException::withMessages([
                'options' => __('A poll must have at least two options.'),
            ]);
        }

        return $data;
    }

    private function authorizePoll(Request $request, Poll $poll): void
    {
        abort_unless(
            $request->user()->isAdmin() ||
            $poll->user_id === $request->user()->id,
            403
        );
    }
}
