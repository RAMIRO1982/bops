<?php

use \App\Models\Company;
use \App\Livewire\CompanyRegistration;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

it('see livewire company search component', function () {

    get(route('register'))
        ->assertSeeLivewire(CompanyRegistration::class);
});

it('can search companies', function () {

    Company::factory()->create(['name' => 'Bops 01']);
    Company::factory()->create(['name' => 'Bops 02']);
    Company::factory()->create(['name' => 'Lalal']);

    livewire(CompanyRegistration::class)
        ->set('companyName', 'Bops')
        ->call('search')
        ->assertSee(['Bops 01', 'Bops 02'])
        ->assertDontSee('Lalal');
});

it('when can select a company', function () {

    $selectedCompany = Company::factory()->create(['name' => 'Bops 01']);
    Company::factory()->create(['name' => 'Bops 02']);
    Company::factory()->create(['name' => 'Lalal']);

    livewire(CompanyRegistration::class)
        ->set('companyName', 'Bops')
        ->call('search')
        ->assertSee(['Bops 01', 'Bops 02'])
        ->call('selectCompany', $selectedCompany->id, $selectedCompany->name)
        ->assertSet('companyId', $selectedCompany->id)
        ->assertSet('companyName', $selectedCompany->name);
});
