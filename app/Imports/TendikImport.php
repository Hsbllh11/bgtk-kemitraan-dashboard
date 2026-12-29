<?php

namespace App\Imports;

use App\Models\Tendik;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class TendikImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    // ⬇️ 3 properti publik untuk laporan di ListTendiks.php
    public int $dibuat = 0;
    public int $diperbarui = 0;
    public int $dilewati = 0;

    public function __construct(
        protected int $tahun,
        protected bool $timpa = false
    ) {}

    public function collection(Collection $rows): void
    {
        $now = now();
        $batch = [];

        foreach ($rows as $row) {
            $nama = trim((string) ($row['nama'] ?? ''));

            if ($nama === '') {
                $this->dilewati++;   // ⬅️ increment baris dilewati
                continue;
            }

            $batch[] = [
                'tahun'                 => $this->tahun,
                'ptk_id'                => $row['ptk_id'] ?? '',
                'nuptk'                 => $row['nuptk'] ?? null,
                'nip'                   => $row['nip'] ?? null,
                'nama'                  => $nama,
                'tanggal_lahir'         => $this->toDate($row['tanggal_lahir'] ?? null),
                'jenis_kelamin'         => $row['jenis_kelamin'] ?? null,
                'sk_pengangkatan'       => $row['sk_pengangkatan'] ?? null,
                'tmt_pengangkatan'      => $this->toDate($row['tmt_pengangkatan'] ?? null),
                'status_kepegawaian'    => $row['status_kepegawaian'] ?? null,
                'pagol_terakhir'        => $row['pagol_terakhir'] ?? null,
                'tmt_pagol_terakhir'    => $this->toDate($row['tmt_pagol_terakhir'] ?? null),
                'pend_terakhir'         => $row['pend_terakhir'] ?? null,
                'jurusan_pend_terakhir' => $row['jurusan_pend_terakhir'] ?? null,
                'nama_prop'             => $row['nama_prop'] ?? null,
                'nama_kab'              => $row['nama_kab'] ?? null,
                'jenis_ptk'             => $row['jenis_ptk'] ?? null,
                'jabatan_ptk'           => $row['jabatan_ptk'] ?? null,
                'npsn'                  => $row['npsn'] ?? '',
                'nama_sekolah'          => $row['nama_sekolah'] ?? null,
                'jenjang'               => $row['jenjang'] ?? null,
                'status_sekolah'        => $row['status_sekolah'] ?? null,
                'nomor_surat_tugas'     => $row['nomor_surat_tugas'] ?? null,
                'tmt_tugas'             => $this->toDate($row['tmt_tugas'] ?? null),
                'masa_kerja_tahun'      => $row['masa_kerja_tahun'] ?? null,
                'update_penugasan'      => $this->toDate($row['update_penugasan'] ?? null),
                'npsn_tambahan'         => $row['npsn_tambahan'] ?? null,
                'sekolah_tambahan'      => $row['sekolah_tambahan'] ?? null,
                'tugas_tambahan'        => $row['tugas_tambahan'] ?? null,
                'sk_tambahan'           => $row['sk_tambahan'] ?? null,
                'tmt_tambahan'          => $this->toDate($row['tmt_tambahan'] ?? null),
                'update_tugas_tambahan' => $this->toDate($row['update_tugas_tambahan'] ?? null),
                'kategori'              => $row['kategori'] ?? null,
                'email'                 => $row['email'] ?? null,
                'belajar_id'            => $row['belajar_id'] ?? null,
                'created_at'            => $now,
                'updated_at'            => $now,
            ];
        }

        if (empty($batch)) {
            return;
        }

        // ----- Hitung jumlah yang sudah ada (untuk laporan) -----
        $ptkIds = collect($batch)->pluck('ptk_id')->filter()->unique()->all();

        $existingSet = Tendik::query()
            ->where('tahun', $this->tahun)
            ->whereIn('ptk_id', $ptkIds)
            ->get(['ptk_id', 'npsn'])
            ->mapWithKeys(fn ($t) => [$t->ptk_id . '|' . $t->npsn => true])
            ->all();

        foreach ($batch as $row) {
            $key = $row['ptk_id'] . '|' . $row['npsn'];
            if (isset($existingSet[$key])) {
                $this->diperbarui++;
            } else {
                $this->dibuat++;
            }
        }

        // ----- Eksekusi -----
        DB::transaction(function () use ($batch) {
            if ($this->timpa) {
                Tendik::where('tahun', $this->tahun)->delete();
                Tendik::insert($batch);
                return;
            }

            Tendik::upsert(
                $batch,
                ['tahun', 'ptk_id', 'npsn'],
                [
                    'nama', 'nuptk', 'nip', 'tanggal_lahir', 'jenis_kelamin',
                    'sk_pengangkatan', 'tmt_pengangkatan', 'status_kepegawaian',
                    'pagol_terakhir', 'tmt_pagol_terakhir', 'pend_terakhir',
                    'jurusan_pend_terakhir', 'nama_prop', 'nama_kab',
                    'jenis_ptk', 'jabatan_ptk', 'nama_sekolah', 'jenjang',
                    'status_sekolah', 'nomor_surat_tugas', 'tmt_tugas',
                    'masa_kerja_tahun', 'update_penugasan', 'npsn_tambahan',
                    'sekolah_tambahan', 'tugas_tambahan', 'sk_tambahan',
                    'tmt_tambahan', 'update_tugas_tambahan', 'kategori',
                    'email', 'belajar_id', 'updated_at',
                ]
            );
        });
    }

    public function chunkSize(): int
    {
        return 500;
    }

    private function toDate($value): ?string
    {
        if (blank($value)) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                    ->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}