<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class DashboardStatsCompaniesChart extends ChartWidget
{
    protected static ?string $heading = 'Companies';
    public ?string $filter = '3months';
    protected static string $color = 'info';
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
            'week' => $data = Trend::model(Company::class)
                ->between(
                    start: now()->subWeek(),
                    end: now(),
                )
                ->perDay()
                ->count(),
            'month' => $data = Trend::model(Company::class)
                ->between(
                    start: now()->subMonth(),
                    end: now(),
                )
                ->perDay()
                ->count(),
            '3months' => $data = Trend::model(Company::class)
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
                    'label' => __('Companies Signups'),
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
