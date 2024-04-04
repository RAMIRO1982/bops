<?php

namespace App\Observers;

use App\Models\Company;

class CompanyObserver
{
    public function created(Company $company): void
    {
        $company->companyRegistrationForms()->createMany([
            ['form' => 1, 'user_type' => 'any', 'completed' => 1],
            ['form' => 2, 'user_type' => 'any', 'completed' => 0],
            ['form' => 3, 'user_type' => 'any', 'completed' => 0],
            ['form' => 4, 'user_type' => 'seller', 'completed' => 0],
            ['form' => 5, 'user_type' => 'any', 'completed' => 0],
            ['form' => 6, 'user_type' => 'any', 'completed' => 0],
        ]);
    }

    public function updated(Company $company): void
    {
    }

    public function deleting(Company $company): void
    {
    }

    public function deleted(Company $company): void
    {
    }
}
