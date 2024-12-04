<?php

namespace App\Filament\Resources;

use App\Enums\SupplierRequestType;
use App\Filament\Resources\SupplierRequestResource\Pages;
use App\Filament\Resources\SupplierRequestResource\RelationManagers;
use App\Models\Coverage;
use App\Models\SupplierRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SupplierRequestResource extends Resource
{
    protected static ?string $model = SupplierRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship(
                        name: 'user',
                        modifyQueryUsing: fn (Builder $query) => $query->orderBy('name')->orderBy('lastname'),
                    )
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => "{$record->name} {$record->lastname}")
                    ->searchable(['name', 'lastname'])
                    ->required(),

                Forms\Components\TextInput::make('required_product')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('coverages')
                    ->multiple()
                    ->relationship('coverages')
                    ->options(
                        Coverage::all()->pluck('coverageable.name', 'id')->toArray()
                    )
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('purchase_email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('segments')
                    ->multiple()
                    ->relationship('segments', 'name')
                    ->required(),

                Forms\Components\Select::make('activities')
                    ->multiple()
                    ->relationship('activities', 'description'),

                Forms\Components\Select::make('request_type')
                    ->options(
                        collect(SupplierRequestType::cases())
                            ->mapWithKeys(fn (SupplierRequestType $type) => [$type->value => __($type->label())])
                            ->toArray()
                    ),

                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Checkbox::make('network_buyers'),

                Forms\Components\Checkbox::make('related_suppliers'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Name')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('user.lastname')
                    ->label('Lastname')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('user.full_name')
                    ->sortable(),

                Tables\Columns\TextColumn::make('state')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'finished' => 'gray',
                        'active' => 'success',
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('sos')
                    ->label('Help')
                    ->sortable()
                    ->boolean()
                    ->trueIcon('heroicon-o-hand-raised')
                    ->falseIcon('')
                    ->alignCenter(),

                Tables\Columns\IconColumn::make('suggestions_exists')
                    ->exists([
                        'suggestions' => fn (Builder $query) => $query->where('contact_supplier', true),
                    ])
                    ->label('Contact Supplier')
                    ->sortable()
                    ->boolean()
                    ->trueIcon('heroicon-o-hand-raised')
                    ->falseIcon('')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('suggestions_count')
                    ->counts('suggestions')
                    ->label('Responses')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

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
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SuggestionsRelationManager::class,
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

    public static function getNavigationBadge(): ?string
    {
        return SupplierRequest::where('state', 'active')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('Active');
    }
}
