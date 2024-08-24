<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\Need;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    public static function getGlobalSearchResultTitle(Model $record): string | Htmlable
    {
        return $record->full_name;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'lastname', 'company.name'];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Users & Stuff');
    }

    public static function getModelLabel(): string
    {
        return __('User');
    }

    public static function getNavigationBadge(): ?string
    {
        return User::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'info';
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Department' => isset($record->department) ? $record->department->name : '-',
            'Position' => isset($record->position) ? $record->position->name : '-',
            'Company' => $record->company->name,
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Toggle::make('admin')
                    ->label('Is admin?'),

                Forms\Components\Select::make('need_id')
                    ->label('User type')
                    ->relationship('need', 'type')
                    ->required()
                    ->live(),

                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('lastname')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('sales_email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->hidden(fn (Forms\Get $get): bool => !empty($get('need_id')) && Need::find($get('need_id'))->type == 'buyer'),

                Forms\Components\Select::make('city')
                    ->relationship('city', 'name')
                    ->required(),

                Forms\Components\TextInput::make('whatsapp')
                    ->required(),

                Forms\Components\TextInput::make('phone'),

                Forms\Components\Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),

                Forms\Components\Select::make('department_id')
                    ->relationship('department', 'name'),

                Forms\Components\Select::make('position_id')
                    ->relationship('position', 'name'),

                Forms\Components\Select::make('purchasingSegments')
                    ->label('Purchasing segments')
                    ->relationship('purchasingSegments', 'name')
                    ->preload()
                    ->multiple(),

                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lastname')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company.name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('need.type')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('city.name')
                    ->searchable()
                    ->sortable(),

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
                Tables\Filters\Filter::make('verified')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('email_verified_at')),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
