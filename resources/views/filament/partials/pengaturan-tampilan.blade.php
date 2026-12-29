<div class="tg-wrap">
    <button
        type="button"
        class="tg-btn"
        title="{{ t('Ganti tema') }}"
        onclick="(function(){var g=document.documentElement.classList.toggle('dark');var m=g?'dark':'light';localStorage.setItem('theme',m);window.dispatchEvent(new CustomEvent('theme-changed',{detail:m}));})()"
    >
        <x-filament::icon icon="heroicon-o-moon" class="tg-moon" />
        <x-filament::icon icon="heroicon-o-sun" class="tg-sun" />
    </button>

    <div class="tg-lang" title="{{ t('Bahasa') }}">
        <a href="{{ route('bahasa', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'on' : '' }}">ID</a>
        <a href="{{ route('bahasa', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'on' : '' }}">EN</a>
    </div>
</div>

<style>
    .tg-wrap { display:inline-flex; align-items:center; gap:8px; margin-inline-end:8px; }
    .tg-btn { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:8px; cursor:pointer; background:none; border:0; color:inherit; }
    .tg-btn:hover { background:rgba(128,128,128,.18); }
    .tg-btn svg { width:20px; height:20px; }
    .tg-sun { display:none; }
    .dark .tg-sun { display:block; }
    .dark .tg-moon { display:none; }
    .tg-lang { display:inline-flex; border:1px solid rgba(128,128,128,.4); border-radius:8px; overflow:hidden; font-size:12px; font-weight:600; }
    .tg-lang a { padding:7px 10px; color:inherit; text-decoration:none; }
    .tg-lang a:hover { background:rgba(128,128,128,.18); }
    .tg-lang a.on { background:#2563eb; color:#fff; }
</style>