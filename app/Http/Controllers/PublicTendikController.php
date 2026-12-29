<?php

namespace App\Http\Controllers;

use App\Models\Tendik;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PublicTendikController extends Controller
{
    public function index(Request $request)
    {
        $tahuns = Tendik::query()->distinct()->orderByDesc('tahun')->pluck('tahun');
        $tahun = (int) ($request->input('tahun') ?: $tahuns->first() ?: now()->year);

        $base = Tendik::query()->where('tahun', $tahun);

        $hitung = fn (string $kolom) => (clone $base)
            ->selectRaw("COALESCE(NULLIF({$kolom}, ''), 'Tidak diketahui') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->pluck('total', 'label');

        $opsi = fn (string $kolom) => (clone $base)
            ->whereNotNull($kolom)->where($kolom, '!=', '')
            ->distinct()->orderBy($kolom)->pluck($kolom);

        // Gabungkan sisa kategori kecil menjadi "Lainnya"
        $ringkas = function (Collection $c, int $n): Collection {
            if ($c->count() <= $n) {
                return $c;
            }

            return $c->take($n)->put('Lainnya', $c->skip($n)->sum());
        };

        $total = (clone $base)->count();
        $lakiLaki = (clone $base)->where('jenis_kelamin', 'L')->count();
        $perempuan = (clone $base)->where('jenis_kelamin', 'P')->count();
        $tanpaGender = max($total - $lakiLaki - $perempuan, 0);

        // ---- Kelompok usia (usia pada akhir tahun data) ----
        $usia = ['< 25' => 0, '25-34' => 0, '35-44' => 0, '45-54' => 0, '55+' => 0];

        foreach ((clone $base)->whereNotNull('tanggal_lahir')->toBase()->pluck('tanggal_lahir') as $lahir) {
            $tahunLahir = (int) substr((string) $lahir, 0, 4);

            if ($tahunLahir < 1900) {
                continue;
            }

            $umur = $tahun - $tahunLahir;

            $kunci = match (true) {
                $umur < 25 => '< 25',
                $umur < 35 => '25-34',
                $umur < 45 => '35-44',
                $umur < 55 => '45-54',
                default => '55+',
            };

            $usia[$kunci]++;
        }

        // ---- Masa kerja ----
        $masaKerja = collect(['0-5 th' => 0, '6-10 th' => 0, '11-20 th' => 0, '21-30 th' => 0, '> 30 th' => 0]);

        (clone $base)
            ->whereNotNull('masa_kerja_tahun')
            ->selectRaw("CASE
                WHEN masa_kerja_tahun <= 5 THEN '0-5 th'
                WHEN masa_kerja_tahun <= 10 THEN '6-10 th'
                WHEN masa_kerja_tahun <= 20 THEN '11-20 th'
                WHEN masa_kerja_tahun <= 30 THEN '21-30 th'
                ELSE '> 30 th' END as label, COUNT(*) as total")
            ->groupBy('label')
            ->pluck('total', 'label')
            ->each(fn ($jumlah, $label) => $masaKerja[$label] = (int) $jumlah);

        $perTahun = Tendik::query()->selectRaw('tahun, COUNT(*) as total')->groupBy('tahun')->orderBy('tahun')->pluck('total', 'tahun');

        $gender = ['Laki-laki' => $lakiLaki, 'Perempuan' => $perempuan];
        if ($tanpaGender > 0) {
            $gender['Tidak diketahui'] = $tanpaGender;
        }

        $seri = fn (Collection|array $data) => [
            'labels' => collect($data)->keys()->map(fn ($k) => (string) $k)->values()->all(),
            'data' => collect($data)->values()->map(fn ($v) => (int) $v)->all(),
        ];

        $charts = [
            'jenis' => $seri($ringkas($hitung('jenis_ptk'), 6)),
            'gender' => $seri($gender),
            'pendidikan' => $seri($ringkas($hitung('pend_terakhir'), 6)),
            'status' => $seri($ringkas($hitung('status_kepegawaian'), 8)),
            'jenjang' => $seri($ringkas($hitung('jenjang'), 8)),
            'usia' => $seri($usia),
            'masaKerja' => $seri($masaKerja),
            'tahun' => $seri($perTahun),
            'kabupaten' => $seri($hitung('nama_kab')),
        ];

        $query = (clone $base)
            ->when($request->filled('nama_kab'), fn ($q) => $q->where('nama_kab', $request->nama_kab))
            ->when($request->filled('jenis_ptk'), fn ($q) => $q->where('jenis_ptk', $request->jenis_ptk))
            ->when($request->filled('status_kepegawaian'), fn ($q) => $q->where('status_kepegawaian', $request->status_kepegawaian))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = '%' . $request->search . '%';

                $q->where(fn ($q) => $q
                    ->where('nama', 'like', $s)
                    ->orWhere('nama_sekolah', 'like', $s)
                    ->orWhere('jabatan_ptk', 'like', $s));
            });

        return view('pages.tendik', [
            'tahun' => $tahun,
            'tahuns' => $tahuns,
            'tendiks' => $query->orderBy('nama')->paginate(15)->withQueryString(),
            'total' => $total,
            'lakiLaki' => $lakiLaki,
            'perempuan' => $perempuan,
            'totalSekolah' => (clone $base)->whereNotNull('npsn')->distinct()->count('npsn'),
            'rataMasaKerja' => (float) (clone $base)->avg('masa_kerja_tahun'),
            'charts' => $charts,
            'kabupatenOpsi' => $opsi('nama_kab'),
            'jenisOpsi' => $opsi('jenis_ptk'),
            'statusOpsi' => $opsi('status_kepegawaian'),
        ]);
    }
}