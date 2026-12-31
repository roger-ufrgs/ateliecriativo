<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class DeliveryScheduleChart extends ChartWidget
{
    protected ?string $heading = 'Delivery Schedule Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
