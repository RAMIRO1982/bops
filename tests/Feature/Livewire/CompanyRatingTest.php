<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CompanyRating;
use App\Models\Company;

use function Pest\Laravel\get;

it('shows company rating', function () {

    // Given a company
    $company = Company::factory()->create();

    // The company rating module is shown
    get(route('home'))
        ->assertSeeLivewire(CompanyRating::class);
});
