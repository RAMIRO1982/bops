<?php

namespace App\Filament\Imports;

use App\Models\Segment;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class SegmentImporter extends Importer
{
    protected static ?string $model = Segment::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('service')
                ->relationship(resolveUsing: 'name')
                ->rules(['required'])
                ->label('Industry')
                ->example('Some service'),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255'])
                ->label('Segment Name')
                ->example('Some segment'),
        ];
    }

    public function resolveRecord(): ?Segment
    {
        // return Segment::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new Segment();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your segment import has completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }
}
