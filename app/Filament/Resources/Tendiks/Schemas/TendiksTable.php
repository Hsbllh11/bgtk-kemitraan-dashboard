<?php

namespace App\Filament\Resources\Tendiks\Schemas;

use App\Models\Tendik;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TendikForm
{
    public static function configure(Schema $schema): Schema
    {
        $tgl = fn (string $nama, string $label) => DatePicker::make($nama)
            ->label($label)
            ->native(false)
            ->displayFormat('d M Y');

        return $schema->components([
            Section::make('Identitas')
                ->schema([
                    Select::make('tahun')
                        ->label('Tahun Data')
                        ->options(fn () => Tendik::tahunOptions())
                        ->default(now()->year)
                        ->searchable()
                        ->required(),
                    TextInput::make('ptk_id')->label('PTK ID')->maxLength(255),
                    TextInput::make('nama')->required()->maxLength(255),
                    TextInput::make('nuptk')->label('NUPTK')->maxLength(255),
                    TextInput::make('nip')->label('NIP')->maxLength(255),
                    $tgl('tanggal_lahir', 'Tanggal Lahir'),
                    Select::make('jenis_kelamin')
                        ->label('Jenis Kelamin')
                        ->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                    TextInput::make('email')->email()->maxLength(255),
                    TextInput::make('belajar_id')->label('Belajar ID')->maxLength(255),
                    TextInput::make('kategori')->maxLength(255),
                ])
                ->columns(2),

            Section::make('Kepegawaian dan Pendidikan')
                ->schema([
                    TextInput::make('status_kepegawaian')->label('Status Kepegawaian')->maxLength(255),
                    TextInput::make('sk_pengangkatan')->label('SK Pengangkatan')->maxLength(255),
                    $tgl('tmt_pengangkatan', 'TMT Pengangkatan'),
                    TextInput::make('pagol_terakhir')->label('Pangkat/Golongan Terakhir')->maxLength(255),
                    $tgl('tmt_pagol_terakhir', 'TMT Pangkat/Golongan Terakhir'),
                    TextInput::make('pend_terakhir')->label('Pendidikan Terakhir')->maxLength(255),
                    TextInput::make('jurusan_pend_terakhir')->label('Jurusan Pendidikan Terakhir')->maxLength(255),
                ])
                ->columns(2),

            Section::make('Penugasan')
                ->schema([
                    TextInput::make('jenis_ptk')->label('Jenis PTK')->maxLength(255),
                    TextInput::make('jabatan_ptk')->label('Jabatan PTK')->maxLength(255),
                    TextInput::make('nama_prop')->label('Provinsi')->maxLength(255),
                    TextInput::make('nama_kab')->label('Kabupaten / Kota')->maxLength(255),
                    TextInput::make('npsn')->label('NPSN')->maxLength(255),
                    TextInput::make('nama_sekolah')->label('Nama Sekolah')->maxLength(255),
                    TextInput::make('jenjang')->maxLength(255),
                    TextInput::make('status_sekolah')->label('Status Sekolah')->maxLength(255),
                    TextInput::make('nomor_surat_tugas')->label('Nomor Surat Tugas')->maxLength(255),
                    $tgl('tmt_tugas', 'TMT Tugas'),
                    TextInput::make('masa_kerja_tahun')->label('Masa Kerja (tahun)')->numeric()->minValue(0),
                    $tgl('update_penugasan', 'Update Penugasan'),
                ])
                ->columns(2),

            Section::make('Tugas Tambahan')
                ->collapsed()
                ->schema([
                    TextInput::make('tugas_tambahan')->label('Tugas Tambahan')->maxLength(255),
                    TextInput::make('npsn_tambahan')->label('NPSN Tambahan')->maxLength(255),
                    TextInput::make('sekolah_tambahan')->label('Sekolah Tambahan')->maxLength(255),
                    TextInput::make('sk_tambahan')->label('SK Tambahan')->maxLength(255),
                    $tgl('tmt_tambahan', 'TMT Tambahan'),
                    $tgl('update_tugas_tambahan', 'Update Tugas Tambahan'),
                ])
                ->columns(2),
        ]);
    }
}