<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoverageResource\Pages;
use App\Filament\Resources\CoverageResource\RelationManagers;
use App\Models\Coverage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoverageResource extends Resource
{
    protected static ?string $model = Coverage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('coverageable_id')
                    ->label('Coverage')
                    ->content(fn (Coverage $record): string => $record->getCustomName())
                    ->extraAttributes(['class' => 'text-xl']),

                Forms\Components\TextInput::make('priority')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('coverageable_id')
                    ->label('Coverage')
                    ->formatStateUsing(fn (Coverage $record): string => $record->getCustomName())
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query
                            ->whereHas('coverageable', function (Builder $query) use ($search): Builder {
                                return $query
                                    ->where('name', 'like', "%{$search}%");
                            });
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('priority')
                    ->sortable()
                    ->numeric()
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
            'index' => Pages\ListCoverages::route('/'),
            'create' => Pages\CreateCoverage::route('/create'),
            'edit' => Pages\EditCoverage::route('/{record}/edit'),
        ];
    }
}
