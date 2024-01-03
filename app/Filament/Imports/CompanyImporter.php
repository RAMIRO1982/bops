<?php

namespace App\Filament\Imports;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Sale;
use App\Models\User;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class CompanyImporter extends Importer
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('user')
                ->relationship(resolveUsing: 'email')
                ->rules(['required'])
                ->label('Company Owner Email')
                ->example('john.doe@example.com'),
            ImportColumn::make('employee')
                ->relationship(resolveUsing: function (string $state): ?Employee {
                    return Employee::query()
                        ->where('detail', $state)
                        ->first();
                })
                ->rules(['required'])
                ->label('Number of Employees')
                ->example('> 1.000'),
            ImportColumn::make('sale')
                ->relationship(resolveUsing: function (string $state): ?Sale {
                    return Sale::query()
                        ->where('detail', $state)
                        ->first();
                })
                ->rules(['required'])
                ->label('Company Revenues')
                ->example('> 1.000.000'),
            ImportColumn::make('experience')
                ->relationship(resolveUsing: function (string $state): ?Experience {
                    return Experience::query()
                        ->where('detail', $state)
                        ->first();
                })
                ->rules(['required'])
                ->label('Company Years')
                ->example('> 10'),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255', 'unique:companies,name'])
                ->label('Company Name')
                ->example('Bops'),
            ImportColumn::make('description')
                ->rules(['required', 'max:65535'])
                ->label('Company Description')
                ->example('Bops is a company that sells bops. We are the best at selling bops. We have been selling bops for over 10 years.'),
            ImportColumn::make('public')
                ->requiredMapping()
                ->castStateUsing(function (string $state): ?bool {
                    if ($state == 'No') {
                        return false;
                    } elseif ($state == 'Yes') {
                        return true;
                    }

                    return null;
                })
                ->rules(['required', 'boolean'])
                ->label('Public Company?')
                ->example('Yes'),
            ImportColumn::make('multinational')
                ->requiredMapping()
                ->castStateUsing(function (string $state): ?bool {
                    if ($state == 'No') {
                        return false;
                    } elseif ($state == 'Yes') {
                        return true;
                    }
                    return null;
                })
                ->rules(['required', 'boolean'])
                ->label('Multinational?')
                ->example('No'),
            ImportColumn::make('email')
                ->rules(['email', 'required', 'max:255'])
                ->label('Company Email')
                ->example('john.doe@example.com'),
        ];
    }

    public function resolveRecord(): ?Company
    {
        // return Company::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new Company();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your company import has completed and '.number_format($import->successful_rows).' '.str('row')->plural($import->successful_rows).' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failedRowsCount).' '.str('row')->plural($failedRowsCount).' failed to import.';
        }

        return $body;
    }
}
