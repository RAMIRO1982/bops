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
use Filament\Pages\Page;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\MorphToSelect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-s-building-storefront';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('Company');
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Pages\EditCompanyGeneralData::class,
            Pages\EditCompanyDetailsForm::class,
            Pages\EditLocationAndCoverageForm::class,
            Pages\EditSupplierProductServiceForm::class,
            Pages\EditDocumentationForm::class
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('user_id')
                    ->label('Administrator')
                    ->relationship(
                        name: 'user',
                        modifyQueryUsing: fn (Builder $query) => $query->orderBy('name')->orderBy('lastname'),
                    )
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => "{$record->name} {$record->lastname}")
                    ->searchable(['name', 'lastname']),

                Forms\Components\Select::make('segments')
                    ->multiple()
                    ->relationship('segments', 'name')
                    ->searchable()
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('whatsapp')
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

                Tables\Columns\ToggleColumn::make('confirmed')
                    ->sortable(),

                Tables\Columns\IconColumn::make('suggested')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('user.full_name')
                    ->label('Admin')
                    ->description(fn (Company $record) => isset($record->user) ? __(\Str::ucwords($record->user->need->type)) : '')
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
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ContactedCompaniesRelationManager::class,
            RelationManagers\ContactingCompaniesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompanyGeneralData::route('/{record}/edit'),
            'edit-company-details-form' => Pages\EditCompanyDetailsForm::route('/{record}/edit-company-details-form'),
            'edit-location-and-coverage-form' => Pages\EditLocationAndCoverageForm::route('/{record}/edit-location-and-coverage-form'),
            'edit-supplier-products-service-form' => Pages\EditSupplierProductServiceForm::route('/{record}/edit-supplier-products-service-form'),
            'edit-documentation-form' => Pages\EditDocumentationForm::route('/{record}/edit-documentation-form'),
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
