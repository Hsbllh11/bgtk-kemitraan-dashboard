<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportTemplate
{
    private const KABUPATEN = [
        'Kota Mataram', 'Kabupaten Lombok Barat', 'Kabupaten Lombok Tengah',
        'Kabupaten Lombok Timur', 'Kabupaten Lombok Utara', 'Kabupaten Sumbawa',
        'Kabupaten Sumbawa Barat', 'Kabupaten Dompu', 'Kabupaten Bima', 'Kota Bima',
    ];

    private const JENIS_MITRA = ['Pemerintah', 'Satuan Pendidikan', 'Perguruan Tinggi', 'Organisasi', 'Komunitas', 'Individu'];
    private const STATUS_AKTIF = ['Aktif', 'Nonaktif'];
    private const STATUS_KEGIATAN = ['Direncanakan', 'Berlangsung', 'Selesai', 'Dibatalkan'];

    public static function for(string $jenis): StreamedResponse
    {
        $tgl = 'Format YYYY-MM-DD (contoh 2025-01-15) atau tanggal Excel biasa';

        return match ($jenis) {
            'keanggotaan' => self::build(
                'format-import-keanggotaan.xlsx',
                [
                    ['nama', true, 'Nama lengkap anggota', 'Ahmad Fauzan'],
                    ['nip_nik', false, 'Diformat teks agar angka 0 di depan tidak hilang', '198501012010011001'],
                    ['instansi', true, 'Nama instansi / lembaga', 'Dinas Pendidikan Provinsi NTB'],
                    ['kabupaten_kota', true, 'Pilih dari daftar', 'Kota Mataram'],
                    ['jabatan', false, 'Jabatan anggota', 'Kepala Bidang'],
                    ['jenis_mitra', true, 'Pilih dari daftar', 'Pemerintah'],
                    ['peran', true, 'Pilih dari daftar', 'Anggota'],
                    ['status', true, 'Kosong dianggap Aktif', 'Aktif'],
                    ['tanggal_bergabung', true, $tgl, '2025-01-15'],
                ],
                [
                    'kabupaten_kota' => self::KABUPATEN,
                    'jenis_mitra' => self::JENIS_MITRA,
                    'peran' => ['Anggota', 'Koordinator', 'Narasumber', 'Fasilitator', 'Mitra'],
                    'status' => self::STATUS_AKTIF,
                ],
                ['nip_nik']
            ),

            'mitra' => self::build(
                'format-import-mitra.xlsx',
                [
                    ['nama_mitra', true, 'Nama mitra', 'Universitas Mataram'],
                    ['jenis_mitra', true, 'Pilih dari daftar', 'Perguruan Tinggi'],
                    ['instansi', false, 'Nama instansi', 'Universitas Mataram'],
                    ['kabupaten_kota', true, 'Pilih dari daftar', 'Kota Mataram'],
                    ['alamat', false, 'Alamat lengkap', 'Jl. Majapahit No. 62'],
                    ['kontak', false, 'Nomor telepon (diformat teks)', '081234567890'],
                    ['email', false, 'Alamat email', 'info@contoh.ac.id'],
                    ['status', true, 'Kosong dianggap Aktif', 'Aktif'],
                    ['tanggal_bergabung', false, $tgl, '2025-02-18'],
                    ['keterangan', false, 'Catatan tambahan', ''],
                ],
                [
                    'jenis_mitra' => self::JENIS_MITRA,
                    'kabupaten_kota' => self::KABUPATEN,
                    'status' => self::STATUS_AKTIF,
                ],
                ['kontak']
            ),

            'kegiatan' => self::build(
                'format-import-kegiatan.xlsx',
                [
                    ['nama_kegiatan', true, 'Nama kegiatan', 'Workshop Kurikulum'],
                    ['jenis_kegiatan', true, 'Pilih dari daftar', 'Workshop'],
                    ['kabupaten_kota', true, 'Pilih dari daftar', 'Kota Mataram'],
                    ['lokasi', false, 'Tempat pelaksanaan', 'Aula BGTK'],
                    ['tanggal_mulai', true, $tgl, '2025-03-10'],
                    ['tanggal_selesai', false, $tgl . '. Tidak boleh sebelum tanggal mulai', '2025-03-12'],
                    ['penanggung_jawab', false, 'Nama penanggung jawab', 'Siti Rahmawati'],
                    ['status', true, 'Kosong dianggap Direncanakan', 'Direncanakan'],
                    ['keterangan', false, 'Catatan tambahan', ''],
                ],
                [
                    'jenis_kegiatan' => ['Pelatihan', 'Workshop', 'Seminar', 'Pendampingan', 'Sosialisasi', 'Rapat', 'Lainnya'],
                    'kabupaten_kota' => self::KABUPATEN,
                    'status' => self::STATUS_KEGIATAN,
                ]
            ),

            'program' => self::build(
                'format-import-program.xlsx',
                [
                    ['nama_program', true, 'Nama program', 'Pendampingan Sekolah Penggerak'],
                    ['jenis_program', true, 'Pilih dari daftar', 'Pendampingan'],
                    ['deskripsi', false, 'Uraian singkat program', ''],
                    ['kabupaten_kota', false, 'Pilih dari daftar', 'Kabupaten Lombok Barat'],
                    ['tanggal_mulai', false, $tgl, '2025-01-01'],
                    ['tanggal_selesai', false, $tgl, '2025-12-31'],
                    ['penanggung_jawab', false, 'Nama penanggung jawab', 'Budi Santoso'],
                    ['status', true, 'Kosong dianggap Direncanakan', 'Berlangsung'],
                    ['keterangan', false, 'Catatan tambahan', ''],
                ],
                [
                    'jenis_program' => ['Pendidikan', 'Pelatihan', 'Pendampingan', 'Pengembangan Kompetensi', 'Pemberdayaan', 'Lainnya'],
                    'kabupaten_kota' => self::KABUPATEN,
                    'status' => self::STATUS_KEGIATAN,
                ]
            ),

            'sekolah' => self::build(
                'format-import-data-sekolah.xlsx',
                [
                    ['nama_sekolah', true, 'Nama sekolah (baris tanpa nama dilewati)', 'SMPN 1 Mataram'],
                    ['nama_kepala_sekolah', false, 'Nama kepala sekolah', 'Dra. Hj. Contoh, M.Pd.'],
                    ['lokasi_sekolah', false, 'Alamat / lokasi sekolah', 'Jl. Pendidikan No. 1'],
                    ['usia', false, 'Angka 0 sampai 100', '55'],
                    ['status_ks', false, 'Pilih dari daftar', 'Kepala Sekolah'],
                    ['status_sekolah', false, 'Pilih dari daftar', 'Negeri'],
                    ['tanggal_pensiun', false, $tgl, '2028-06-30'],
                    ['akhir_periode', false, 'Teks bebas', ''],
                    ['periode_penugasan', false, 'Teks bebas', ''],
                    ['pemetaan', false, 'Pilih dari daftar', 'VALID_MAPPING'],
                ],
                [
                    'status_ks' => ['Kepala Sekolah', 'PLT Kepala Sekolah'],
                    'status_sekolah' => ['Negeri', 'Swasta'],
                    'pemetaan' => ['VALID_MAPPING', 'UNMAPPED'],
                ],
                [],
                ['Kabupaten/Kota TIDAK ada di file ini. Pilih saat menekan tombol Import Data.']
            ),

            'tendik' => self::build(
                'format-import-tendik.xlsx',
                [
                    ['ptk_id', false, 'ID PTK dari Dapodik. Jika diisi, impor ulang memperbarui data, bukan menggandakan', ''],
                    ['nuptk', false, 'Wajib berformat teks (16 digit)', '1234567890123456'],
                    ['nip', false, 'Format teks', '198501012010011001'],
                    ['nama', true, 'Nama lengkap (baris tanpa nama dilewati)', 'Contoh Nama'],
                    ['tanggal_lahir', false, $tgl, '1985-01-01'],
                    ['jenis_kelamin', false, 'L atau P', 'L'],
                    ['sk_pengangkatan', false, 'Nomor SK pengangkatan', ''],
                    ['tmt_pengangkatan', false, $tgl, ''],
                    ['status_kepegawaian', false, 'Contoh: PNS, PPPK, Honorer Sekolah', 'PNS'],
                    ['pagol_terakhir', false, 'Pangkat/golongan terakhir', 'III/b'],
                    ['tmt_pagol_terakhir', false, $tgl, ''],
                    ['pend_terakhir', false, 'Pendidikan terakhir', 'S1'],
                    ['jurusan_pend_terakhir', false, 'Jurusan', ''],
                    ['nama_prop', false, 'Provinsi', 'Prov. Nusa Tenggara Barat'],
                    ['nama_kab', false, 'Kabupaten/kota', 'Kota Mataram'],
                    ['jenis_ptk', false, 'Contoh: Tenaga Administrasi Sekolah, Pustakawan', 'Tenaga Administrasi Sekolah'],
                    ['jabatan_ptk', false, 'Jabatan PTK', ''],
                    ['npsn', false, 'NPSN sekolah (format teks)', '50200000'],
                    ['nama_sekolah', false, 'Nama sekolah', 'SMPN 1 Mataram'],
                    ['jenjang', false, 'SD, SMP, SMA, SMK, SLB, dst.', 'SMP'],
                    ['status_sekolah', false, 'Negeri / Swasta', 'Negeri'],
                    ['nomor_surat_tugas', false, 'Nomor surat tugas', ''],
                    ['tmt_tugas', false, $tgl, ''],
                    ['masa_kerja_tahun', false, 'Angka', '10'],
                    ['update_penugasan', false, $tgl, ''],
                    ['npsn_tambahan', false, 'NPSN sekolah tambahan', ''],
                    ['sekolah_tambahan', false, 'Nama sekolah tambahan', ''],
                    ['tugas_tambahan', false, 'Tugas tambahan', ''],
                    ['sk_tambahan', false, 'SK tugas tambahan', ''],
                    ['tmt_tambahan', false, $tgl, ''],
                    ['update_tugas_tambahan', false, $tgl, ''],
                    ['kategori', false, 'Kategori', ''],
                    ['email', false, 'Alamat email', ''],
                    ['belajar_id', false, 'Belajar ID', ''],
                ],
                ['jenis_kelamin' => ['L', 'P']],
                ['ptk_id', 'nuptk', 'nip', 'npsn', 'npsn_tambahan', 'nomor_surat_tugas', 'sk_pengangkatan', 'sk_tambahan', 'belajar_id'],
                ['Tahun TIDAK ada di file ini. Pilih saat menekan tombol Import Data.']
            ),
        };
    }

    /**
     * @param array<int, array{0:string,1:bool,2:string,3:string}> $columns [kolom, wajib, keterangan, contoh]
     * @param array<string, array<int, string>> $options  daftar pilihan per kolom (jadi dropdown)
     * @param array<int, string> $teks  kolom yang diformat sebagai teks
     * @param array<int, string> $catatan  catatan tambahan di sheet Petunjuk
     */
    private static function build(string $filename, array $columns, array $options, array $teks = [], array $catatan = []): StreamedResponse
    {
        $book = new Spreadsheet();
        $data = $book->getActiveSheet()->setTitle('Data');
        $info = $book->createSheet()->setTitle('Petunjuk');
        $list = $book->createSheet()->setTitle('Pilihan');

        $listCol = 0;

        // ---------- Sheet Data ----------
        foreach ($columns as $i => [$kolom, $wajib, $ket, $contoh]) {
            $col = Coordinate::stringFromColumnIndex($i + 1);

            $data->setCellValue($col . '1', $kolom);
            $data->getColumnDimension($col)->setWidth(max(18, strlen($kolom) + 6));

            $data->getStyle($col . '1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $wajib ? 'B91C1C' : '1D4ED8'],
                ],
            ]);

            if (in_array($kolom, $teks, true)) {
                $data->getStyle("{$col}2:{$col}1000")->getNumberFormat()->setFormatCode('@');
            }

            if (isset($options[$kolom])) {
                $listCol++;
                $lc = Coordinate::stringFromColumnIndex($listCol);
                $values = array_values($options[$kolom]);

                foreach ($values as $r => $v) {
                    $list->setCellValue($lc . ($r + 1), $v);
                }

                $validation = new DataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Nilai tidak valid');
                $validation->setError('Pilih salah satu nilai dari daftar.');
                $validation->setFormula1(sprintf('Pilihan!$%s$1:$%s$%d', $lc, $lc, count($values)));

                $data->setDataValidation("{$col}2:{$col}1000", $validation);
            }
        }

        $data->freezePane('A2');

        // ---------- Sheet Petunjuk ----------
        $info->setCellValue('A1', 'PETUNJUK PENGISIAN');
        $info->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $info->setCellValue('A2', 'Isi data pada sheet "Data" mulai baris 2. Jangan mengubah nama kolom di baris 1. Header merah = wajib, biru = opsional.');

        foreach (['Kolom', 'Wajib', 'Keterangan', 'Contoh'] as $i => $h) {
            $info->setCellValue(Coordinate::stringFromColumnIndex($i + 1) . '4', $h);
        }
        $info->getStyle('A4:D4')->getFont()->setBold(true);
        $info->getStyle('A4:D4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E5E7EB');

        $row = 5;
        foreach ($columns as [$kolom, $wajib, $ket, $contoh]) {
            if (isset($options[$kolom])) {
                $ket .= '. Pilihan: ' . implode(', ', $options[$kolom]);
            }

            $info->setCellValue("A{$row}", $kolom);
            $info->setCellValue("B{$row}", $wajib ? 'Ya' : 'Tidak');
            $info->setCellValue("C{$row}", $ket);
            $info->setCellValueExplicit("D{$row}", (string) $contoh, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $row++;
        }

        foreach ($catatan as $c) {
            $row++;
            $info->setCellValue("A{$row}", $c);
            $info->getStyle("A{$row}")->getFont()->setBold(true);
        }

        $info->getColumnDimension('A')->setWidth(24);
        $info->getColumnDimension('B')->setWidth(10);
        $info->getColumnDimension('C')->setWidth(90);
        $info->getColumnDimension('D')->setWidth(34);

        // ---------- Sheet Pilihan (tersembunyi) ----------
        $list->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}