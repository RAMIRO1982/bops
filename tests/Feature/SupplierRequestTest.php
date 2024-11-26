<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    $this->user = User::factory()->buyer()->create();
});

test('only buyers can see the supplier requests', function () {

    get(route('supplier-requests.index'))
        ->assertRedirect('/login');

    actingAs($this->user)
        ->get(route('supplier-requests.index'))
        ->assertSee(__('Request a supplier'));
});
