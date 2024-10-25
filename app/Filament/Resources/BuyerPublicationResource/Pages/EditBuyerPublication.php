<?php

namespace App\Filament\Resources\BuyerPublicationResource\Pages;

use App\Filament\Resources\BuyerPublicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBuyerPublication extends EditRecord
{
    protected static string $resource = BuyerPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
