@php
    $other = app()->getLocale() === 'fa' ? 'en' : 'fa';
@endphp

<a href="{{ route('locale', $other) }}"
   class="icon-btn w-auto gap-1.5 px-2 text-xs font-semibold"
   title="{{ $other === 'en' ? 'English' : 'فارسی' }}"
   aria-label="{{ $other === 'en' ? 'Switch to English' : 'تغییر زبان به فارسی' }}">
    <i data-lucide="languages" class="h-[18px] w-[18px]"></i>
    <span>{{ $other === 'en' ? 'EN' : 'فا' }}</span>
</a>
