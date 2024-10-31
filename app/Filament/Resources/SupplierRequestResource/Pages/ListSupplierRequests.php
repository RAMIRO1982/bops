<?php

namespace App\Filament\Resources\SupplierRequestResource\Pages;

use App\Filament\Resources\SupplierRequestResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListSupplierRequests extends ListRecords
{
    protected static string $resource = SupplierRequestResource::class;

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
            'help' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('sos', true)->where('created_at', '>', now()->subDays(3))),
            'Contact Supplier' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('suggestions', fn ($suggestion) => $suggestion->where('contact_supplier', true)->where('created_at', '>', now()->subDays(3)))),
        ];
    }
}
