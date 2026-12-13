<style>
    .sp { display: inline; padding: 0 .35rem; border-radius: .4rem; background: rgba(148,163,184,.22); color: transparent;
          text-shadow: 0 0 9px rgba(226,232,240,.9); cursor: pointer; user-select: none; transition: all .25s; }
    .sp:hover { background: rgba(148,163,184,.34); }
    .sp.on { color: inherit; text-shadow: none; background: rgba(139,92,246,.18); user-select: text; }
</style>
<script>
    document.addEventListener('click', e => { const s = e.target.closest('.sp'); if (s) s.classList.toggle('on'); });
</script>
