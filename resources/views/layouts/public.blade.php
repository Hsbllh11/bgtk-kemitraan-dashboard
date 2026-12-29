@php
    $menu = [
        ['/', 'Beranda'],
        ['/profil', 'Profil'],
        ['/kemitraan', 'Kemitraan'],
        ['/sekolah', 'Data Sekolah'],
        ['/tendik', 'Tendik'],
        ['/program', 'Program'],
        ['/kegiatan', 'Kegiatan'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Terapkan tema sebelum halaman tampil agar tidak berkedip --}}
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (t !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();

        function toggleTema() {
            var gelap = document.documentElement.classList.toggle('dark');
            var mode = gelap ? 'dark' : 'light';
            localStorage.setItem('theme', mode);
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: mode }));
        }
    </script>

    <title>@yield('title', 'BGTK Kemitraan NTB')</title>

    <meta
        name="description"
        content="@yield('description', 'BGTK Kemitraan Nusa Tenggara Barat')"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            {{-- LOGO --}}
            <a href="/" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-700 text-lg font-bold text-white shadow-sm">
                    B
                </div>

                <div>
                    <div class="text-sm font-bold tracking-wide text-slate-900">BGTK NTB</div>
                    <div class="text-xs text-slate-500">{{ t('Kemitraan') }}</div>
                </div>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <nav class="hidden items-center gap-6 lg:flex">
                @foreach ($menu as [$url, $label])
                    <a
                        href="{{ $url }}"
                        class="text-sm font-medium transition hover:text-blue-700 {{ request()->is(ltrim($url, '/') ?: '/') ? 'text-blue-700' : 'text-slate-600' }}"
                    >
                        {{ t($label) }}
                    </a>
                @endforeach
            </nav>

            {{-- PENGATURAN + DASHBOARD --}}
            <div class="hidden items-center gap-3 lg:flex">
                @include('layouts.partials.pengaturan')

                <a
                    href="/admin"
                    class="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                >
                    {{ t('Dashboard') }}
                </a>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button
                type="button"
                class="rounded-lg border border-slate-200 px-3 py-2 text-slate-600 lg:hidden"
                onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
            >
                ☰
            </button>

        </div>

        {{-- MOBILE NAVIGATION --}}
        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-6 py-4 lg:hidden">
            <div class="flex flex-col gap-2">

                <div class="mb-2 flex items-center gap-3">
                    @include('layouts.partials.pengaturan')
                </div>

                @foreach ($menu as [$url, $label])
                    <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-slate-50">
                        {{ t($label) }}
                    </a>
                @endforeach

                <a
                    href="/admin"
                    class="mt-2 rounded-xl bg-blue-700 px-5 py-3 text-center text-sm font-semibold text-white"
                >
                    {{ t('Dashboard') }}
                </a>

            </div>
        </div>
    </header>


    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>


    {{-- FOOTER --}}
    <footer class="mt-20 bg-slate-950 text-white">
        <div class="mx-auto max-w-7xl px-6 py-12">

            <div class="grid gap-10 md:grid-cols-3">

                <div>
                    <h3 class="text-lg font-bold">BGTK Nusa Tenggara Barat</h3>

                    <p class="mt-3 max-w-md text-sm leading-6 text-slate-400">
                        {{ t('Platform informasi dan pengelolaan data kemitraan BGTK Nusa Tenggara Barat.') }}
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold">{{ t('Navigasi') }}</h3>

                    <div class="mt-4 flex flex-col gap-2 text-sm text-slate-400">
                        @foreach ($menu as [$url, $label])
                            <a href="{{ $url }}" class="hover:text-white">{{ t($label) }}</a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold">{{ t('Sistem') }}</h3>

                    <div class="mt-4 flex flex-col gap-2 text-sm text-slate-400">
                        <a href="/admin" class="hover:text-white">{{ t('Dashboard') }}</a>
                        <span>Nusa Tenggara Barat</span>
                    </div>
                </div>

            </div>

            <div class="mt-10 border-t border-slate-800 pt-6 text-sm text-slate-500">
                © {{ date('Y') }} BGTK Nusa Tenggara Barat.
                {{ t('Seluruh hak cipta dilindungi.') }}
            </div>

        </div>
    </footer>

</body>
</html>