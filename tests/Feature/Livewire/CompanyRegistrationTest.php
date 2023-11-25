<?php

use \App\Models\Company;
use \App\Models\Segment;
use \App\Livewire\CompanyRegistration;
use \App\Livewire\ServiceRegistration;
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

it('show the the services dropdown', function () {

    $segments = Segment::factory(3)->create();

    livewire(ServiceRegistration::class)
        ->assertSee([$segments[0]->service->name, $segments[1]->service->name, $segments[2]->service->name]);
});
