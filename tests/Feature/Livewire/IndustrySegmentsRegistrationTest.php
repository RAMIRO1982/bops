<?php

use App\Livewire\IndustrySegmentsRegistration;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(IndustrySegmentsRegistration::class)
        ->assertStatus(200);
});

it('show the the industries dropdown', function () {

    $segments = \App\Models\Segment::factory(3)->create();

    \Pest\Livewire\livewire(IndustrySegmentsRegistration::class)
        ->assertSee([$segments[0]->industry->name, $segments[1]->industry->name, $segments[2]->industry->name]);
});

