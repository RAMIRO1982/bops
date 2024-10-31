<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Models\Company;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCompanies extends ListRecords
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'Not Confirmed' => Tab::make()
                ->badge(fn () => Company::where('confirmed', false)
                    ->whereHas('companyRegistrationForms', function ($query) {
                        $query->where('form', 5)->where('completed', 1);
                    })
                    ->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('confirmed', false)
                    ->whereHas('companyRegistrationForms', function ($query) {
                        $query->where('form', 5)->where('completed', 1);
                    })
                ),
        ];
    }
}
