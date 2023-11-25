<?php

use App\Livewire\ServiceRegistration;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(ServiceRegistration::class)
        ->assertStatus(200);
});

it('show the the services dropdown', function () {

    $segments = \App\Models\Segment::factory(3)->create();

    \Pest\Livewire\livewire(ServiceRegistration::class)
        ->assertSee([$segments[0]->service->name, $segments[1]->service->name, $segments[2]->service->name]);
});

