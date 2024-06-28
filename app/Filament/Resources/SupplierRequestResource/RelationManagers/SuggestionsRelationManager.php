<?php

namespace App\Filament\Resources\SupplierRequestResource\RelationManagers;

use App\Models\Company;
use App\Models\RequestSuggestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use phpDocumentor\Reflection\DocBlock\Tags\Author;

class SuggestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'suggestions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('company_id')
                    ->label('Suggested Company')
                    ->content(fn (RequestSuggestion $record): string => isset($record->company) ? $record->company->name : 'No company')
                    ->extraAttributes(['class' => 'text-xl']),

                Forms\Components\Placeholder::make('user_id')
                    ->label('Who suggested this?')
                    ->content(fn (RequestSuggestion $record): string => $record->user->name.' - '.\Str::ucfirst($record->user->need->type))
                    ->extraAttributes(['class' => 'text-xl']),

                Forms\Components\TextInput::make('phone')
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('website')
                    ->maxLength(255),

                Forms\Components\Select::make('known')
                    ->options(['' => '- Please choose an option -'] + RequestSuggestion::getKnowTypes()),

                Forms\Components\Textarea::make('description'),

                Forms\Components\Hidden::make('user_id')->default(auth()->id()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Supplier')
            ->columns([
                Tables\Columns\TextColumn::make('company.name'),
                Tables\Columns\IconColumn::make('contact_supplier')
                    ->boolean()
                    ->trueIcon('heroicon-o-hand-raised')
                    ->falseIcon('')
                    ->alignCenter(),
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
