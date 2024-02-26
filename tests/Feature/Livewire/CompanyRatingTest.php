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

    // Given a company
    $company = Company::factory()->create();

    // The company rating module is shown
    get(route('home'))
        ->assertSeeLivewire(CompanyRating::class);
});
