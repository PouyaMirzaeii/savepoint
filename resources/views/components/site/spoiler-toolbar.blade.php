@props(['target'])
<div class="mb-2 flex flex-wrap items-center gap-3 text-xs text-muted">
    <button type="button" onclick="wrapSpoiler('{{ $target }}')"
            class="rounded-full border border-line px-3 py-1 transition hover:border-accent hover:text-accent">🙈 اسپویل</button>
    <span>متن رو انتخاب کن و دکمه رو بزن؛ یا خودت بین دو خط عمودی بنویس: <bdi dir="ltr">||متن||</bdi></span>
</div>
<script>
    window.wrapSpoiler = window.wrapSpoiler || function (id) {
        const t = document.getElementById(id);
        if (!t) return;
        const a = t.selectionStart, b = t.selectionEnd, v = t.value;
        const sel = v.slice(a, b) || 'متن اسپویل';
        t.value = v.slice(0, a) + '||' + sel + '||' + v.slice(b);
        t.focus();
        t.setSelectionRange(a + 2, a + 2 + sel.length);
        t.dispatchEvent(new Event('input'));
    };
</script>
