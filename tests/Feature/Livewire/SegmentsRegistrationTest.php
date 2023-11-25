<?php

use App\Livewire\ServiceRegistration;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(ServiceRegistration::class)
        ->assertStatus(200);
});
