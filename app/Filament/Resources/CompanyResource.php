<?php

namespace App\Filament\Resources;

use App\Filament\Imports\CompanyImporter;
use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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

                Forms\Components\TextInput::make('email')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Checkbox::make('public'),

                Forms\Components\Checkbox::make('multinational'),

                Forms\Components\TextInput::make('employees')
                    ->numeric(),

                Forms\Components\TextInput::make('sales')
                    ->numeric(),

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\TextInput::make('foundation_year')
                    ->numeric(),

                Forms\Components\Select::make('locations')
                    ->multiple()
                    ->relationship('locations', 'name')
                    ->searchable()
                    ->preload(),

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

                Forms\Components\Select::make('keywords')
                    ->multiple()
                    ->relationship('keywords', 'name')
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

                Forms\Components\Select::make('activities')
                    ->label('Activities')
                    ->multiple()
                    ->relationship('activities', 'description')
                    ->searchable()
                    ->preload(),

                Forms\Components\Textarea::make('description')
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
            ])
            ->headerActions([
                Tables\Actions\ImportAction::make()
                    ->importer(CompanyImporter::class)
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\CertificationsRelationManager::class,
            RelationManagers\PaymentsRelationManager::class,
            RelationManagers\SegmentsRelationManager::class,
            RelationManagers\LocationsRelationManager::class,
            RelationManagers\ActivitiesRelationManager::class,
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
