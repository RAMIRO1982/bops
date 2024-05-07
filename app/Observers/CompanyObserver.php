<?php

namespace App\Observers;

use App\Models\Company;
use App\Models\User;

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
        $company->activities()->detach();
        $company->locations()->detach();
        $company->coverages()->detach();
        $company->segments()->detach();
        $company->certifications()->detach();
        $company->payments()->detach();
        $company->challenges()->detach();
        $company->products()->detach();
        $company->clients()->detach();
        $company->companyRegistrationForms()->each(fn ($form) => $form->delete());
        $company->ratings()->each(fn ($rating) => $rating->delete());
        User::where('company_id', $company->id)->get()->each(fn ($user) => $user->delete());
    }

    public function deleted(Company $company): void
    {
    }
}
