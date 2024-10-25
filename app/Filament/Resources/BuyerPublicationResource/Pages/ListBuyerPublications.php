<?php

namespace App\Filament\Resources\BuyerPublicationResource\Pages;

use App\Filament\Resources\BuyerPublicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuyerPublications extends ListRecords
{
    protected static string $resource = BuyerPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
