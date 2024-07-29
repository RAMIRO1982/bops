<?php

namespace App\Filament\Resources\CompanyResource\Pages;

use App\Filament\Resources\CompanyResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class EditDocumentationForm extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    public function form(Form $form): Form
    {
        return $form->schema([
            Select::make('certifications')
                ->multiple()
                ->relationship('certifications', 'name')
                ->searchable()
                ->preload(),

            TextInput::make('sales')
                ->numeric(),

            TextInput::make('employees')
                ->numeric(),

            Select::make('buyerPaymentTerms')
                ->multiple()
                ->relationship('buyerPaymentTerms', 'detail')
                ->searchable()
                ->preload(),

            Select::make('sellerPaymentTerms')
                ->multiple()
                ->relationship('sellerPaymentTerms', 'detail')
                ->searchable()
                ->preload(),

            Toggle::make('public'),

            Toggle::make('multinational'),
        ]);
    }
}
