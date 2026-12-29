<?php

namespace App\Filament\Resources\Tendiks\Widgets;

use App\Models\Tendik;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;

abstract class TendikChartWidget extends ChartWidget
{
    protected const WARNA = [
        '#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed',
        '#0891b2', '#db2777', '#65a30d', '#ea580c', '#475569',
    ];

    /** Dropdown tahun; tahun terbaru ada di urutan pertama (jadi pilihan awal). */
    protected function getFilters(): ?array
    {
        return Tendik::query()
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->mapWithKeys(fn ($t) => [(string) $t => "Tahun {$t}"])
            ->all();
    }

    protected function tahun(): ?int
    {
        return $this->filter ? (int) $this->filter : Tendik::query()->max('tahun');
    }

    protected function hitung(string $kolom): Collection
    {
        return Tendik::query()
            ->where('tahun', $this->tahun())
            ->selectRaw("COALESCE(NULLIF({$kolom}, ''), 'Tidak diketahui') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();
    }

    protected function warna(int $n): array
    {
        return $n > 0
            ? array_map(fn ($i) => self::WARNA[$i % count(self::WARNA)], range(0, $n - 1))
            : [];
    }

    protected function susun(Collection $data, string $label): array
    {
        return [
            'datasets' => [[
                'label' => $label,
                'data' => $data->pluck('total')->map(fn ($v) => (int) $v)->all(),
                'backgroundColor' => $this->warna($data->count()),
            ]],
            'labels' => $data->pluck('label')->all(),
        ];
    }
}