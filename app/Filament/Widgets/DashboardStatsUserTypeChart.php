<?php

namespace App\Filament\Widgets;

use App\Models\Need;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class DashboardStatsUserTypeChart extends ChartWidget
{
    protected static ?string $heading = 'Users';
    protected static ?string $maxHeight = '200px';

    protected function getData(): array
    {
        $sellers = User::whereHas('need', function($query) {
                $query->where('type', 'seller');
            })
            ->count();
        $buyers = User::whereHas('need', function($query) {
                $query->where('type', 'buyer');
            })->count();

        return [
            'labels' => [
                __('Sellers'),
                __('Buyers'),
            ],
            'datasets' => [
                [
                    'data' => [$sellers, $buyers],
                    'backgroundColor' => [
                        'rgb(255, 99, 132)',
                        'rgb(255, 205, 86)',
                    ],
                ]
            ]
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
