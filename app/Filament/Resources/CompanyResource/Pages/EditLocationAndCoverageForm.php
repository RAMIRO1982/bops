<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use App\Models\Coverage;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class EditLocationAndCoverageForm extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('address')
                ->maxLength(255)
                ->columnSpanFull(),

            Select::make('locations')
                ->multiple()
                ->relationship('locations', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('coverages')
                ->multiple()
                ->relationship('coverages')
                ->options(
                    Coverage::all()->pluck('coverageable.name', 'id')->toArray()
                )
                ->searchable()
                ->preload()
                ->required(),
        ]);
    }

}
