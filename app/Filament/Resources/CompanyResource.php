<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Filament\Resources\CountryResource\RelationManagers\ContinentRelationManager;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('employee_id')
                    ->relationship('employee', 'detail')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('sale_id')
                    ->relationship('sale', 'detail')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('locations')
                    ->multiple()
                    ->relationship('locations', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('segments')
                    ->multiple()
                    ->relationship('segments', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('certifications')
                    ->multiple()
                    ->relationship('certifications', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('payments')
                    ->multiple()
                    ->relationship('payments', 'detail')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('cities')
                    ->label('Coverage - Cities')
                    ->multiple()
                    ->relationship('cities', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('countries')
                    ->label('Coverage - Countries')
                    ->multiple()
                    ->relationship('countries', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('continents')
                    ->label('Coverage - Continents')
                    ->multiple()
                    ->relationship('continents', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\RichEditor::make('description')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->sortable()
                    ->date('Y-m-d H:i:s'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->sortable()
                    ->date('Y-m-d H:i:s'),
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
            ContinentRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
