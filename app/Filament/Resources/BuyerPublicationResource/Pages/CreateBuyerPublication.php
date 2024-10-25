<?php

namespace App\Filament\Resources\BuyerPublicationResource\Pages;

use App\Filament\Resources\BuyerPublicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBuyerPublication extends CreateRecord
{
    protected static string $resource = BuyerPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [

        ];
    }
}
