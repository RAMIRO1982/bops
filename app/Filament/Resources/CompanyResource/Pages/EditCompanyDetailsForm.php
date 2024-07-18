<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class EditCompanyDetailsForm extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('website')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Select::make('segments')
                    ->multiple()
                    ->relationship('segments', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('activities')
                    ->label('Activities')
                    ->multiple()
                    ->relationship('activities', 'description')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('type_clients')
                    ->options([
                        'B2B' => 'B2B',
                        'B2C' => 'B2C',
                        'B2B+B2C' => 'B2B+B2C',
                    ])
                    ->required(),

                TextInput::make('foundation_year')
                    ->numeric(),

                TextInput::make('tax_id')
                    ->maxLength(255),

                Textarea::make('description')
                    ->required()
                    ->columnSpanFull()
                    ->rows(3)
                    ->maxLength(255),
            ]);
    }
}
