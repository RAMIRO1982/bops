<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use App\Models\SupplierRequest;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class DashboardStatsSupplierRequestChart extends ChartWidget
{
    protected static ?string $heading = 'Supplier Requests';
    public ?string $filter = '3months';
    protected static string $color = 'success';
    protected static ?string $maxHeight = '200px';

    protected function getFilters(): ?array
    {
        return [
            'week' => __('Last Week'),
            'month' => __('Last Month'),
            '3months' => __('Last 3 Months'),
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter;

        match($filter) {
            'week' => $data = Trend::model(SupplierRequest::class)
                ->between(
                    start: now()->subWeek(),
                    end: now(),
                )
                ->perDay()
                ->count(),
            'month' => $data = Trend::model(SupplierRequest::class)
                ->between(
                    start: now()->subMonth(),
                    end: now(),
                )
                ->perDay()
                ->count(),
            '3months' => $data = Trend::model(SupplierRequest::class)
                ->between(
                    start: now()->subMonths(3),
                    end: now(),
                )
                ->perMonth()
                ->count(),
        };

        return [
            'datasets' => [
                [
                    'label' => __('Supplier Requests Issued'),
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
