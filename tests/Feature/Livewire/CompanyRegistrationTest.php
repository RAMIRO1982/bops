<?php

use \App\Models\Company;
use \App\Livewire\CompanyRegistration;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

it('companies can be searched', function () {

    Company::factory()->create([
        'name' => 'Bops 01',
        'confirmed' => 1
    ]);
    Company::factory()->create([
        'name' => 'Bops 02',
        'confirmed' => 1
    ]);
    Company::factory()->create([
        'name' => 'Lalal',
        'confirmed' => 1
    ]);

    livewire(CompanyRegistration::class)
        ->set('company_name', 'Bops')
        ->call('search')
        ->assertSee(['Bops 01', 'Bops 02'])
        ->assertDontSee('Lalal');
});

it('company can be selected in the dropdown', function () {

    $selectedCompany = Company::factory()->create([
        'name' => 'Bops 01',
        'confirmed' => 1
    ]);

    Company::factory()->create([
        'name' => 'Bops 02',
        'confirmed' => 1
    ]);

    Company::factory()->create([
        'name' => 'Lalal',
        'confirmed' => 1
    ]);

    livewire(CompanyRegistration::class)
        ->set('company_name', 'Bops')
        ->call('search')
        ->assertSee(['Bops 01', 'Bops 02'])
        ->call('setCompany', $selectedCompany->id, $selectedCompany->name)
        ->assertSet('company_id', $selectedCompany->id)
        ->assertSet('company_name', $selectedCompany->name);
});
