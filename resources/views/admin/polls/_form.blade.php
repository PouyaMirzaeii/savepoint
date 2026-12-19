@php
    $existing = $poll->exists ? $poll->options->keyBy('id') : collect();
    $source = old('options', $poll->exists
        ? $poll->options->map(fn ($o) => ['id' => $o->id, 'label' => $o->label])->all()
        : [['label' => ''], ['label' => '']]);
    $rows = collect($source)->map(fn ($r) => [
        'id' => $r['id'] ?? null,
        'label' => $r['label'] ?? '',
        'votes' => (int) optional($existing->get($r['id'] ?? 0))->votes_count,
    ])->values()->all();
    $fmt = fn ($d) => $d ? $d->format('Y-m-d\TH:i') : '';
    $isActive = old('is_active', $poll->exists ? (int) $poll->is_active : 1);
@endphp

<div>
    <label for="question" class="mb-1 block text-sm text-muted">{{ __('Question') }}</label>
    <input id="question" name="question" type="text" maxlength="255" required class="field"
           value="{{ old('question', $poll->question) }}">
    @error('question')<p class="mt-1 text-sm text-hot">{{ $message }}</p>@enderror
</div>

<div>
    <label for="description" class="mb-1 block text-sm text-muted">{{ __('Description') }}</label>
    <textarea id="description" name="description" rows="3" maxlength="2000" class="field">{{ old('description', $poll->description) }}</textarea>
    @error('description')<p class="mt-1 text-sm text-hot">{{ $message }}</p>@enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="starts_at" class="mb-1 block text-sm text-muted">{{ __('Starts at') }}</label>
        <input id="starts_at" name="starts_at" type="datetime-local" class="field"
               value="{{ old('starts_at', $fmt($poll->starts_at)) }}">
        @error('starts_at')<p class="mt-1 text-sm text-hot">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="ends_at" class="mb-1 block text-sm text-muted">{{ __('Ends at') }}</label>
        <input id="ends_at" name="ends_at" type="datetime-local" class="field"
               value="{{ old('ends_at', $fmt($poll->ends_at)) }}">
        @error('ends_at')<p class="mt-1 text-sm text-hot">{{ $message }}</p>@enderror
    </div>
</div>

<label class="flex items-center gap-2 text-sm">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" @checked($isActive)>
    <span>{{ __('Active') }}</span>
</label>

<div x-data="{ rows: @js($rows), add() { if (this.rows.length < 10) this.rows.push({ id: null, label: '', votes: 0 }) }, remove(i) { this.rows.splice(i, 1) } }">
    <div class="flex items-center justify-between">
        <span class="text-sm text-muted">{{ __('Options') }}</span>
        <button type="button" @click="add()" x-show="rows.length < 10" class="text-sm text-accent hover:underline">+ {{ __('Add option') }}</button>
    </div>
    <div class="mt-3 space-y-3">
        <template x-for="(row, i) in rows" :key="i">
            <div class="flex items-center gap-3">
                <template x-if="row.id">
                    <input type="hidden" :name="`options[${i}][id]`" :value="row.id">
                </template>
                <input type="text" :name="`options[${i}][label]`" x-model="row.label" maxlength="120" class="field flex-1"
                       :placeholder="'{{ __('Option') }} ' + (i + 1)">
                <span x-show="row.votes > 0" class="whitespace-nowrap text-xs text-muted" x-text="row.votes + ' {{ __('Votes') }}'"></span>
                <button type="button" @click="remove(i)" x-show="rows.length > 2 && !row.votes" class="text-hot hover:underline">{{ __('Remove') }}</button>
            </div>
        </template>
    </div>
    @if ($errors->has('options') || $errors->has('options.*'))
        <p class="mt-2 text-sm text-hot">{{ $errors->first('options') ?: $errors->first('options.*') }}</p>
    @endif
</div>

<div class="flex items-center gap-4">
    <button type="submit" class="btn-primary">{{ __('Save poll') }}</button>
    <a href="{{ route('admin.polls.index') }}" class="text-sm text-muted hover:text-ink">{{ __('Cancel') }}</a>
</div>
