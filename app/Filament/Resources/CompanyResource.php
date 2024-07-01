<?php

namespace App\Filament\Resources;

use App\Filament\Imports\CompanyImporter;
use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\MorphToSelect;
use Illuminate\Database\Eloquent\Model;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-s-building-storefront';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Toggle::make('confirmed'),

                Forms\Components\Select::make('user_id')
                    ->label('Administrator')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('whatsapp')
                    ->maxLength(255),

                Forms\Components\Fieldset::make('FORM 01')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('segments')
                        ->multiple()
                        ->relationship('segments', 'name')
                        ->searchable()
                        ->preload(),
                ])
                ->columns(2),

                Forms\Components\Fieldset::make('FORM 02')
                    ->schema([
                        Forms\Components\TextInput::make('website')
                            ->maxLength(255),

                        Forms\Components\Select::make('activities')
                            ->label('Activities')
                            ->multiple()
                            ->relationship('activities', 'description')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('type_clients')
                            ->options([
                                'B2B' => 'B2B',
                                'B2C' => 'B2C',
                                'B2B+B2C' => 'B2B+B2C',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('foundation_year')
                            ->numeric(),

                        Forms\Components\TextInput::make('tax_id')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->columnSpanFull()
                            ->rows(3)
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Fieldset::make('FORM 03')
                    ->schema([
                        Forms\Components\Select::make('locations')
                            ->multiple()
                            ->relationship('locations', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('address')
                            ->maxLength(255),

                        Forms\Components\Select::make('coverages')
                            ->multiple()
                            ->relationship('coverages')
                            ->options(
                                Coverage::all()->pluck('coverageable.name', 'id')->toArray()
                            )
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Forms\Components\Fieldset::make('FORM 04')
                    ->schema([
                        Forms\Components\TextInput::make('catalog'),

                        Forms\Components\Select::make('products')
                            ->multiple()
                            ->relationship('products', 'description')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Textarea::make('differential')
                            ->maxLength(255),

                        Forms\Components\Select::make('clients')
                            ->multiple()
                            ->relationship('clients', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('video_link'),
                    ])
                    ->columns(2),

                Forms\Components\Fieldset::make('FORM 05')
                    ->schema([
                        Forms\Components\Select::make('certifications')
                            ->multiple()
                            ->relationship('certifications', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('sales')
                            ->numeric(),

                        Forms\Components\TextInput::make('employees')
                            ->numeric(),

                        Forms\Components\Select::make('payments')
                            ->multiple()
                            ->relationship('payments', 'detail')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Toggle::make('public'),

                        Forms\Components\Toggle::make('multinational'),
                    ])
                    ->columns(2),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('confirmed')
                    ->sortable(),

                Tables\Columns\IconColumn::make('suggested')
                    ->boolean()
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('user.name')
                    ->description(fn (Company $record) => isset($record->user) ? $record->user->need->type : '')
                    ->sortable(),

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
            ->headerActions([
                Tables\Actions\ImportAction::make()
                    ->importer(CompanyImporter::class)
            ]);
    }

    public static function getRelations(): array
    {
        return [
//            RelationManagers\CertificationsRelationManager::class,
//            RelationManagers\PaymentsRelationManager::class,
//            RelationManagers\SegmentsRelationManager::class,
//            RelationManagers\LocationsRelationManager::class,
//            RelationManagers\ActivitiesRelationManager::class,
//            RelationManagers\CoveragesRelationManager::class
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

    public static function getNavigationBadge(): ?string
    {
        return Company::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'info';
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            $record->description
        ];
    }
}
