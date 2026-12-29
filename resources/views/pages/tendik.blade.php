@extends('layouts.public')

@section('title', 'Data Tendik | BGTK NTB')

@section('description', 'Data tenaga kependidikan di Nusa Tenggara Barat.')

@section('content')

@php
    $persen = fn ($n) => $total > 0 ? round($n / $total * 100, 1) : 0;

    $kpi = [
        ['Total Tendik ' . $tahun, number_format($total, 0, ',', '.'), 'Seluruh PTK terdata', 'bg-blue-50 text-blue-600',
            'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
        ['Laki-laki', number_format($lakiLaki, 0, ',', '.'), $persen($lakiLaki) . '% dari total', 'bg-sky-50 text-sky-600',
            'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
        ['Perempuan', number_format($perempuan, 0, ',', '.'), $persen($perempuan) . '% dari total', 'bg-pink-50 text-pink-600',
            'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z'],
        ['Jumlah Sekolah', number_format($totalSekolah, 0, ',', '.'), 'Sekolah dengan tendik', 'bg-emerald-50 text-emerald-600',
            'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z'],
        ['Rata-rata Masa Kerja', number_format($rataMasaKerja, 1, ',', '.') . ' th', 'Per tenaga kependidikan', 'bg-amber-50 text-amber-600',
            'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ];

    // [id, judul, subjudul, kelas kolom, tinggi]
    $kartu = [
        ['jenis', 'Jenis PTK', 'Guru dan tenaga kependidikan', 'lg:col-span-1', 'h-64'],
        ['gender', 'Jenis Kelamin', 'Komposisi laki-laki dan perempuan', 'lg:col-span-1', 'h-64'],
        ['pendidikan', 'Pendidikan Terakhir', 'Jenjang pendidikan tertinggi', 'lg:col-span-1', 'h-64'],
        ['status', 'Status Kepegawaian', 'Berdasarkan jenis kepegawaian', 'lg:col-span-2', 'h-72'],
        ['jenjang', 'Jenjang Sekolah', 'Tempat bertugas', 'lg:col-span-1', 'h-72'],
        ['usia', 'Kelompok Usia', 'Usia pada akhir tahun ' . $tahun, 'lg:col-span-1', 'h-64'],
        ['masaKerja', 'Masa Kerja', 'Lama bertugas (tahun)', 'lg:col-span-1', 'h-64'],
        ['tahun', 'Jumlah Tendik per Tahun', 'Perbandingan antar tahun', 'lg:col-span-1', 'h-64'],
        ['kabupaten', 'Sebaran Kabupaten / Kota', 'Jumlah tendik di setiap wilayah', 'lg:col-span-3', 'h-80'],
    ];
@endphp

{{-- HERO --}}
<section class="relative overflow-hidden bg-slate-950">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-950 via-slate-950 to-slate-900"></div>
    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-20">
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-400">Tenaga Kependidikan</p>
        <h1 class="mt-3 text-4xl font-bold tracking-tight text-white sm:text-5xl">Data Tendik</h1>
        <p class="mt-4 max-w-2xl text-lg leading-8 text-slate-300">
            Informasi tenaga kependidikan di Provinsi Nusa Tenggara Barat.
        </p>

        @if ($tahuns->isNotEmpty())
            <div class="mt-8 flex flex-wrap items-center gap-2">
                <span class="mr-1 text-sm" style="color:#94a3b8;">Tahun data:</span>
                @foreach ($tahuns as $t)
                    @php $aktif = $t == $tahun; @endphp
                    <a href="{{ route('tendik', ['tahun' => $t]) }}"
                       class="rounded-full px-4 py-1.5 text-sm font-semibold transition"
                       style="
                            color:#ffffff !important;
                            background:{{ $aktif ? '#2563eb' : 'rgba(255,255,255,.12)' }} !important;
                            border:1px solid {{ $aktif ? '#2563eb' : 'rgba(255,255,255,.35)' }} !important;
                            text-decoration:none;
                            {{ $aktif ? 'box-shadow:0 10px 20px -8px rgba(37,99,235,.6);' : '' }}
                       "
                       onmouseover="if(!{{ $aktif ? 'true' : 'false' }}) this.style.background='rgba(255,255,255,.22)'"
                       onmouseout="if(!{{ $aktif ? 'true' : 'false' }}) this.style.background='rgba(255,255,255,.12)'">
                        {{ $t }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">

        @if ($tahuns->isEmpty())
            <div class="rounded-2xl bg-white p-12 text-center text-slate-500 shadow-sm ring-1 ring-slate-200">
                Belum ada data tendik.
            </div>
        @else

        {{-- KARTU RINGKASAN --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($kpi as [$label, $nilai, $ket, $warna, $ikon])
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $warna }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $nilai }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $ket }}</p>
                </div>
            @endforeach
        </div>

        {{-- GRAFIK --}}
        <div class="mt-8 grid gap-5 lg:grid-cols-3">
            @foreach ($kartu as [$id, $judul, $sub, $kolom, $tinggi])
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 {{ $kolom }}">
                    <h2 class="text-base font-bold text-slate-900">{{ $judul }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $sub }}</p>
                    <div class="relative mt-4 {{ $tinggi }}">
                        <canvas id="chart-{{ $id }}"></canvas>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- FILTER --}}
        <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <form method="GET" action="{{ route('tendik') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Tahun</label>
                    <select name="tahun" onchange="this.form.submit()"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @foreach ($tahuns as $t)
                            <option value="{{ $t }}" @selected($t == $tahun)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Cari nama / sekolah / jabatan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Masukkan kata pencarian..."
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Kabupaten / Kota</label>
                    <select name="nama_kab"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua</option>
                        @foreach ($kabupatenOpsi as $item)
                            <option value="{{ $item }}" @selected(request('nama_kab') === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Jenis PTK</label>
                    <select name="jenis_ptk"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua</option>
                        @foreach ($jenisOpsi as $item)
                            <option value="{{ $item }}" @selected(request('jenis_ptk') === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Status Kepegawaian</label>
                    <select name="status_kepegawaian"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua</option>
                        @foreach ($statusOpsi as $item)
                            <option value="{{ $item }}" @selected(request('status_kepegawaian') === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-3 lg:col-span-3">
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('tendik', ['tahun' => $tahun]) }}"
                       class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TABEL --}}
        <div class="mt-8 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-900">Daftar Tendik {{ $tahun }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($tendiks->total(), 0, ',', '.') }} data ditemukan.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            @foreach (['No', 'Nama', 'Jenis PTK', 'Jabatan', 'Sekolah', 'Kabupaten / Kota', 'Status Kepegawaian'] as $th)
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $th }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tendiks as $i => $t)
                            <tr class="hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $tendiks->firstItem() + $i }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $t->nama }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $t->jenis_ptk ?: '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $t->jabatan_ptk ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-900">{{ $t->nama_sekolah ?: '-' }}</p>
                                    @if ($t->jenjang)
                                        <p class="mt-1 text-xs text-slate-500">{{ $t->jenjang }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $t->nama_kab ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $t->status_kepegawaian ?: '-' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada data yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tendiks->hasPages())
                <div class="border-t border-slate-200 px-6 py-5">{{ $tendiks->links() }}</div>
            @endif
        </div>

        @endif
    </div>
</section>

@if ($tahuns->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const DATA = @json($charts);
        const TAHUN = {{ $tahun }};
        const WARNA = ['#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed', '#0891b2', '#db2777', '#65a30d', '#ea580c', '#64748b'];
        const GENDER = { 'Laki-laki': '#0ea5e9', 'Perempuan': '#ec4899', 'Tidak diketahui': '#94a3b8' };
        const angka = (n) => Number(n).toLocaleString('id-ID');

        // [id, tipe, key data, opsi]
        const DAFTAR = [
            ['jenis', 'doughnut', 'jenis'],
            ['gender', 'doughnut', 'gender', { gender: true }],
            ['pendidikan', 'doughnut', 'pendidikan'],
            ['status', 'bar', 'status', { horizontal: true, beragam: true }],
            ['jenjang', 'bar', 'jenjang', { beragam: true }],
            ['usia', 'bar', 'usia', { warna: '#2563eb' }],
            ['masa-kerja', 'bar', 'masaKerja', { warna: '#16a34a' }],
            ['tahun', 'bar', 'tahun', { sorot: String(TAHUN) }],
            ['kabupaten', 'bar', 'kabupaten', { horizontal: true, beragam: true }],
        ];

        const registry = [];

        function gelap() { return document.documentElement.classList.contains('dark'); }

        function buat() {
            registry.splice(0).forEach((c) => c.destroy());

            const teks = gelap() ? '#94a3b8' : '#64748b';
            const garis = gelap() ? 'rgba(148,163,184,.15)' : 'rgba(100,116,139,.15)';
            const tepi = gelap() ? '#0f172a' : '#ffffff';

            DAFTAR.forEach(([id, tipe, key, opt = {}]) => {
                const el = document.getElementById('chart-' + id);
                const d = DATA[key];

                if (!el || !d) return;

                let warna;
                if (opt.gender) warna = d.labels.map((l) => GENDER[l] || '#94a3b8');
                else if (opt.sorot) warna = d.labels.map((l) => (l === opt.sorot ? '#2563eb' : '#94a3b8'));
                else if (opt.beragam || tipe === 'doughnut') warna = d.labels.map((_, i) => WARNA[i % WARNA.length]);
                else warna = opt.warna || WARNA[0];

                const base = {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: { callbacks: { label: (c) => ' ' + angka(c.parsed.y ?? c.parsed.x ?? c.parsed) } },
                    },
                };

                const config = tipe === 'doughnut'
                    ? {
                        type: 'doughnut',
                        data: { labels: d.labels, datasets: [{ data: d.data, backgroundColor: warna, borderColor: tepi, borderWidth: 2 }] },
                        options: {
                            ...base,
                            cutout: '62%',
                            plugins: {
                                ...base.plugins,
                                legend: { position: 'bottom', labels: { color: teks, boxWidth: 10, boxHeight: 10, padding: 12, font: { size: 11 } } },
                            },
                        },
                    }
                    : {
                        type: 'bar',
                        data: { labels: d.labels, datasets: [{ data: d.data, backgroundColor: warna, borderRadius: 6, maxBarThickness: 36 }] },
                        options: {
                            ...base,
                            indexAxis: opt.horizontal ? 'y' : 'x',
                            plugins: { ...base.plugins, legend: { display: false } },
                            scales: {
                                x: { beginAtZero: true, grid: { color: opt.horizontal ? garis : 'transparent' }, ticks: { color: teks, precision: 0, font: { size: 11 } } },
                                y: { beginAtZero: true, grid: { color: opt.horizontal ? 'transparent' : garis }, ticks: { color: teks, precision: 0, font: { size: 11 } } },
                            },
                        },
                    };

                registry.push(new Chart(el, config));
            });
        }

        buat();

        // Gambar ulang saat tema diganti
        new MutationObserver(buat).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    })();
</script>
@endif

@endsection