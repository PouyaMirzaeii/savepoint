(function () {
  'use strict';
  var fa = (document.documentElement.lang || 'fa').indexOf('fa') === 0;
  var T = fa
    ? { show: 'نمایش رمز عبور', hide: 'پنهان کردن رمز عبور' }
    : { show: 'Show password', hide: 'Hide password' };
  var S = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
  var EYE = S + '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
  var EYE_OFF = S + '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>';

  var st = document.createElement('style');
  st.textContent = [
    '.pw-wrap{position:relative;display:block}',
    '.pw-wrap input::-ms-reveal,.pw-wrap input::-ms-clear{display:none}',
    '.pw-eye{position:absolute;top:50%;inset-inline-end:.7rem;transform:translateY(-50%);display:flex;align-items:center;justify-content:center;width:1.9rem;height:1.9rem;padding:0;border:0;background:transparent;color:inherit;opacity:.55;cursor:pointer;border-radius:.5rem;transition:opacity .15s,background .15s}',
    '.pw-eye:hover,.pw-eye:focus-visible{opacity:1;background:rgba(139,92,246,.15);outline:none}'
  ].join('');
  document.head.appendChild(st);

  function enhance(input) {
    if (input.dataset.pwToggle || input.hasAttribute('data-no-toggle')) return;
    if (input.hasAttribute(':type') || input.hasAttribute('x-bind:type')) return;
    input.dataset.pwToggle = '1';

    var cs = getComputedStyle(input);
    var wrap = document.createElement('div');
    wrap.className = 'pw-wrap';
    wrap.style.margin = cs.margin;
    var pw = input.parentNode.clientWidth, iw = input.offsetWidth;
    if (iw > 0 && pw > 0 && iw < pw * 0.85) {
      wrap.style.display = 'inline-block';
      wrap.style.width = iw + 'px';
      wrap.style.maxWidth = '100%';
    }
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    input.style.margin = '0';
    input.style.paddingInlineEnd = '2.9rem';

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'pw-eye';
    btn.innerHTML = EYE;
    btn.setAttribute('aria-label', T.show);
    btn.setAttribute('aria-pressed', 'false');
    btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
    btn.addEventListener('click', function () {
      var shown = input.type === 'text';
      input.type = shown ? 'password' : 'text';
      btn.innerHTML = shown ? EYE : EYE_OFF;
      btn.setAttribute('aria-label', shown ? T.show : T.hide);
      btn.setAttribute('aria-pressed', shown ? 'false' : 'true');
      input.focus();
    });
    wrap.appendChild(btn);
  }

  function scan() {
    var list = document.querySelectorAll('input[type="password"]:not([data-pw-toggle])');
    for (var i = 0; i < list.length; i++) enhance(list[i]);
  }

  function start() {
    scan();
    new MutationObserver(scan).observe(document.documentElement, { childList: true, subtree: true });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
