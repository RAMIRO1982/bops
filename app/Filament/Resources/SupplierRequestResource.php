<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierRequestResource\Pages;
use App\Models\SupplierRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SupplierRequestResource extends Resource
{
    protected static ?string $model = SupplierRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('segment_id')
                    ->relationship('segment', 'name')
                    ->required(),
                Forms\Components\TextInput::make('required_product')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('purchase_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('request_type')
                    ->options([
                        'urgent_purchase' => 'Urgent purchase',
                        'priority_purchase' => 'Priority purchase',
                        'regular_purchase' => 'Regular purchase',
                        'supplier_prospecting' => 'Supplier prospecting',
                        'market_quotation' => 'Market price quotation',
                        'bidding_process' => 'Bidding process',
                    ]),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('segment.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('required_product')
                    ->searchable(),
                Tables\Columns\TextColumn::make('purchase_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('request_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSupplierRequests::route('/'),
            'create' => Pages\CreateSupplierRequest::route('/create'),
            'edit' => Pages\EditSupplierRequest::route('/{record}/edit'),
        ];
    }
}
