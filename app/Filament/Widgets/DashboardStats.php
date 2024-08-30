<?php

namespace App\Filament\Widgets;

use App\Models\Certification;
use App\Models\Company;
use App\Models\Feedback;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $last3days = now()->subDays(3);

        return [
            Stat::make(__('Companies to review'),
                Company::where('confirmed', false)
                    ->whereHas('companyRegistrationForms', function($query) {
                        $query->where('form', 5)->where('completed', 1);
                    })
                    ->count())
                ->description(__('Unconfirmed companies with complete registration'))
                ->descriptionColor('text-gray-500')
                ->icon('heroicon-o-building-storefront')
                ->url('admin/companies?activeTab=Not+Confirmed'),
            Stat::make(__('Help with a request'), SupplierRequest::where('sos', true)
                    ->where('created_at', '>', $last3days)
                    ->count()
                )
                ->description(__('In the last 3 days'))
                ->descriptionColor('text-gray-500')
                ->icon('heroicon-o-question-mark-circle')
                ->url('admin/supplier-requests?activeTab=help'),
            Stat::make(__('Supplier contact'), RequestSuggestion::where('contact_supplier', true)
                    ->where('created_at', '>', $last3days)
                    ->count()
                )
                ->description(__('In the last 3 days'))
                ->descriptionColor('text-gray-500')
                ->color('text-blue-600')
                ->icon('heroicon-o-envelope')
                ->url('admin/supplier-requests?activeTab=Contact+Supplier'),
            Stat::make(__('Feedback'), Feedback::where('created_at', '>', $last3days)->count())
                ->description(__('In the last 3 days'))
                ->descriptionColor('text-gray-500')
                ->url('admin/feedback')
                ->color('warning')
                ->icon('heroicon-o-exclamation-circle'),
            Stat::make(__('Unverified certifications'), Certification::where('verified', false)->count())
                ->url('admin/certifications')
                ->color('warning')
                ->icon('heroicon-o-document-text'),
        ];
    }
}
