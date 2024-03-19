<?php

namespace App\Filament\Resources\SupplierRequestResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SuggestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'suggestions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('company')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('website')
                    ->maxLength(255),

                Forms\Components\Select::make('known')
                    ->options([
                        '' => '- Please choose an option -',
                        'supplier' => 'I have had it as a supplier',
                        'colleagues' => 'Colleagues recommended it to me',
                        'ads' => 'Advertising, social networks or business fairs',
                    ]),

                Forms\Components\Textarea::make('description'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Supplier')
            ->columns([
                Tables\Columns\TextColumn::make('company'),
                Tables\Columns\TextColumn::make('created_at')->date()
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
