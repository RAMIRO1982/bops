<?php

namespace App\Filament\Resources\SupplierRequestResource\RelationManagers;

use App\Enums\RequestSuggestionType;
use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\User;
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
                Forms\Components\Select::make('company_id')
                    ->label('Suggested Company')
                    ->relationship('company', 'name'),

                Forms\Components\Select::make('user_id')
                    ->label('Who suggested this?')
                    ->relationship('user', 'name')
                    ->getOptionLabelFromRecordUsing(fn (User $user) => $user->name . ' ' . $user->lastname),

                Forms\Components\TextInput::make('phone')
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('website')
                    ->maxLength(255),

                Forms\Components\Select::make('known')
                    ->options(
                        collect(RequestSuggestionType::cases())
                            ->mapWithKeys(fn(RequestSuggestionType $type) => [$type->value => __($type->label())])
                            ->toArray()
                    ),

                Forms\Components\Textarea::make('description')->columnSpanFull(),

                Forms\Components\Hidden::make('user_id')->default(auth()->id()),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Supplier')
            ->columns([
                Tables\Columns\TextColumn::make('company.name')->sortable(),
                Tables\Columns\TextColumn::make('user.full_name')->sortable(),
                Tables\Columns\IconColumn::make('contact_supplier')
                    ->boolean()
                    ->trueIcon('heroicon-o-hand-raised')
                    ->falseIcon('')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')->sortable()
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
            ])
            ->defaultSort('created_at', 'desc');
    }
}
