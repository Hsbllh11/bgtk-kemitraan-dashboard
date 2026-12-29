<?php

namespace App\Filament\Resources\Tendiks\Widgets;

use App\Models\Tendik;
use Filament\Widgets\ChartWidget;

class TendikPerTahunChart extends ChartWidget
{
    protected ?string $heading = 'Jumlah Tendik per Tahun';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $data = Tendik::query()
            ->selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->pluck('total', 'tahun');

        return [
            'datasets' => [[
                'label' => 'Jumlah Tendik',
                'data' => $data->values()->map(fn ($v) => (int) $v)->all(),
                'backgroundColor' => '#2563eb',
            ]],
            'labels' => $data->keys()->map(fn ($t) => (string) $t)->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}