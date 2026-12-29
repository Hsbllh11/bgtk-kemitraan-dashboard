<?php

namespace App\Filament\Resources\Tendiks\Widgets;

class TendikStatusChart extends TendikChartWidget
{
    protected ?string $heading = 'Tendik per Status Kepegawaian';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        return $this->susun($this->hitung('status_kepegawaian'), 'Jumlah');
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}