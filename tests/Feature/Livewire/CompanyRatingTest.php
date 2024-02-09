<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CompanyRating;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Foundation;
use App\Models\Rating;
use App\Models\Sale;

use function Pest\Laravel\get;

it('shows company rating', function () {

    // Given a rated company
    Employee::factory()->create();
    Sale::factory()->create();
    Foundation::factory()->create();
    $company = Company::factory()->create();

    Rating::factory()->for($company)->count(3)->create();

    // When I visit the home page, then I should see the company amount of ratings
    get(route('home'))
        ->assertSeeLivewire(CompanyRating::class);
});

it('shows company rating without rating', function () {

    // Given a rated company
    Employee::factory()->create();
    Sale::factory()->create();
    Foundation::factory()->create();
    $company = Company::factory()->create();

    // When I visit the home page, then I should see the company amount of ratings
    get(route('home'))
        ->assertSeeLivewire(CompanyRating::class);
});
