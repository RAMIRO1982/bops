<?php

use \App\Models\Company;
use \App\Models\Segment;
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

it('shows services and segments if the company does not exist', function () {

    Company::factory()->create(['name' => 'Bops 01']);

    livewire(CompanyRegistration::class)
        ->set('companyName', 'Lala')
        ->call('selectCompany', 123456, 'Lala')
        ->assertSee(['Industries', 'Segments']);
});

it('hide services and segments if the company exists', function () {

    $company = Company::factory()->create(['name' => 'Bops 01']);

    livewire(CompanyRegistration::class)
        ->call('selectCompany', $company->id, $company->name)
        ->assertSet('showServiceAndSegment', false);
});

it('show the the services dropdown', function () {

    $segments = Segment::factory(3)->create();

    livewire(CompanyRegistration::class)
        ->assertSee([$segments[0]->service->name, $segments[1]->service->name, $segments[2]->service->name]);
});
