@extends('layouts.public')

@section('title', 'Profil | BGTK NTB')

@section('description', 'Profil BGTK Nusa Tenggara Barat.')

@section('content')

@php
    // Ganti isi di bawah ini dengan data sebenarnya
    $visi = '[Tuliskan visi di sini. Satu kalimat singkat yang menggambarkan tujuan jangka panjang.]';

    $misi = [
        '[Misi pertama: tuliskan satu poin misi.]',
        '[Misi kedua: tuliskan satu poin misi.]',
        '[Misi ketiga: tuliskan satu poin misi.]',
        '[Misi keempat: tambah atau hapus sesuai kebutuhan.]',
    ];

    $tugas = [
        ['[Tugas pokok 1]', '[Uraian singkat tugas pokok. Maksimal dua kalimat.]'],
        ['[Tugas pokok 2]', '[Uraian singkat tugas pokok. Maksimal dua kalimat.]'],
        ['[Tugas pokok 3]', '[Uraian singkat tugas pokok. Maksimal dua kalimat.]'],
    ];

    $angka = [
        ['[00]', '[Label statistik 1]'],
        ['[00]', '[Label statistik 2]'],
        ['[00]', '[Label statistik 3]'],
        ['[00]', '[Label statistik 4]'],
    ];

    $tim = [
        ['[Nama Pimpinan]', '[Jabatan]'],
        ['[Nama Pejabat 1]', '[Jabatan]'],
        ['[Nama Pejabat 2]', '[Jabatan]'],
        ['[Nama Pejabat 3]', '[Jabatan]'],
    ];

    $kontak = [
        ['Alamat', '[Alamat lengkap kantor]'],
        ['Telepon', '[Nomor telepon]'],
        ['Email', '[alamat@email.go.id]'],
        ['Jam Layanan', '[Senin - Jumat, 08.00 - 16.00 WITA]'],
    ];
@endphp

{{-- HERO --}}
<section class="relative overflow-hidden bg-slate-950">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-950 via-slate-950 to-slate-900"></div>
    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-600/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-20">
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-400">Tentang Kami</p>
        <h1 class="mt-3 text-4xl font-bold tracking-tight text-white sm:text-5xl">Profil BGTK NTB</h1>
        <p class="mt-4 max-w-2xl text-lg leading-8 text-slate-300">
            [Kalimat pembuka singkat tentang lembaga. Ganti dengan deskripsi satu sampai dua kalimat.]
        </p>
    </div>
</section>

{{-- TENTANG --}}
<section class="bg-white py-16">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 lg:grid-cols-2 lg:px-8">

        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Sekilas</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">[Judul bagian tentang]</h2>

            <div class="mt-5 space-y-4 leading-7 text-slate-600">
                <p>[Paragraf pertama. Jelaskan apa itu BGTK Nusa Tenggara Barat, sejarah singkat, dan wilayah kerjanya.]</p>
                <p>[Paragraf kedua. Jelaskan peran lembaga dalam kemitraan dan peningkatan mutu pendidikan.]</p>
            </div>
        </div>

        {{-- Placeholder foto --}}
        <div class="flex aspect-[4/3] items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 text-center">
            <div class="px-6">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                </svg>
                <p class="mt-3 text-sm font-medium text-slate-500">[Foto kantor / kegiatan]</p>
                <p class="mt-1 text-xs text-slate-400">Rekomendasi 1200 x 900 px</p>
            </div>
        </div>
    </div>
</section>

{{-- ANGKA --}}
<section class="bg-slate-50 py-12">
    <div class="mx-auto grid max-w-7xl gap-5 px-6 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
        @foreach ($angka as [$nilai, $label])
            <div class="rounded-2xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-4xl font-bold text-blue-600">{{ $nilai }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- VISI & MISI --}}
<section class="bg-white py-16">
    <div class="mx-auto grid max-w-7xl gap-6 px-6 lg:grid-cols-2 lg:px-8">

        <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-blue-800 p-8 text-white shadow-lg">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-200">Visi</p>
            <p class="mt-4 text-xl font-semibold leading-8">{{ $visi }}</p>
        </div>

        <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Misi</p>
            <ol class="mt-4 space-y-3">
                @foreach ($misi as $i => $item)
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600">{{ $i + 1 }}</span>
                        <span class="leading-7 text-slate-600">{{ $item }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- TUGAS & FUNGSI --}}
<section class="bg-slate-50 py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Peran Kami</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">Tugas dan Fungsi</h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($tugas as $i => [$judul, $uraian])
                <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl font-bold text-blue-600">
                        {{ sprintf('%02d', $i + 1) }}
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ $judul }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $uraian }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- STRUKTUR / TIM --}}
<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Organisasi</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">Pimpinan dan Pejabat</h2>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($tim as [$nama, $jabatan])
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                    <div class="flex aspect-square items-center justify-center bg-slate-100">
                        <svg class="h-16 w-16 text-slate-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/>
                        </svg>
                    </div>
                    <div class="p-5 text-center">
                        <p class="font-semibold text-slate-900">{{ $nama }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $jabatan }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Bagan organisasi --}}
        <div class="mt-8 flex h-56 items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 text-center">
            <div class="px-6">
                <p class="text-sm font-medium text-slate-500">[Gambar bagan struktur organisasi]</p>
                <p class="mt-1 text-xs text-slate-400">Unggah gambar bagan, lalu tampilkan di sini</p>
            </div>
        </div>
    </div>
</section>

{{-- KONTAK --}}
<section class="bg-slate-50 py-16">
    <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-2 lg:px-8">

        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Hubungi Kami</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">Kontak</h2>

            <dl class="mt-8 space-y-5">
                @foreach ($kontak as [$label, $isi])
                    <div class="flex gap-4">
                        <dt class="w-28 shrink-0 text-sm font-semibold text-slate-900">{{ $label }}</dt>
                        <dd class="text-sm leading-6 text-slate-600">{{ $isi }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Placeholder peta --}}
        <div class="flex min-h-64 items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-white text-center">
            <div class="px-6">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                <p class="mt-3 text-sm font-medium text-slate-500">[Peta lokasi (embed Google Maps)]</p>
            </div>
        </div>
    </div>
</section>

@endsection