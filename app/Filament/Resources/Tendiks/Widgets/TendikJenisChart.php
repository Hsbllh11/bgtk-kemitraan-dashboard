<?php

namespace App\Filament\Resources\Tendiks\Widgets;

class TendikJenisChart extends TendikChartWidget
{
    protected ?string $heading = 'Tendik per Jenis PTK';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        return $this->susun($this->hitung('jenis_ptk'), 'Jumlah');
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