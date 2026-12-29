<?php

namespace App\Filament\Resources\Tendiks\Widgets;

class TendikKabupatenChart extends TendikChartWidget
{
    protected ?string $heading = 'Tendik per Kabupaten / Kota';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '380px';

    protected function getData(): array
    {
        return $this->susun($this->hitung('nama_kab'), 'Jumlah');
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}