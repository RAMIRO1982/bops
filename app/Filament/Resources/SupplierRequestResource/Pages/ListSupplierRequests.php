<?php

namespace App\Filament\Resources\SupplierRequestResource\Pages;

use App\Filament\Resources\SupplierRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSupplierRequests extends ListRecords
{
    protected static string $resource = SupplierRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
