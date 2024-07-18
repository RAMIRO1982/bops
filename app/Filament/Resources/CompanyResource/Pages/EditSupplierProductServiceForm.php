<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class EditSupplierProductServiceForm extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('catalog')
                ->columnSpanFull(),

            Select::make('products')
                ->multiple()
                ->relationship('products', 'description')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('clients')
                ->multiple()
                ->relationship('clients', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Textarea::make('differential')
                ->maxLength(255)
                ->columnSpanFull(),

            TextInput::make('video_link')
                ->columnSpanFull(),
        ]);
    }
}
