<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class OrdersByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Orders By Category Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
