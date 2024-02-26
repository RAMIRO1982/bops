<?php

namespace App\Filament\Imports;

use App\Models\Keyword;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class KeywordImporter extends Importer
{
    protected static ?string $model = Keyword::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('segment')
                ->relationship(resolveUsing: 'name')
                ->rules(['required'])
                ->label('Segment')
                ->example('Some segment'),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255'])
                ->label('Keyword Name')
                ->example('Some keyword'),
        ];
    }

    public function resolveRecord(): ?Keyword
    {
        // return Keyword::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new Keyword();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your keyword import has completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }
}
