<?php

test('only logged users can see the supplier requests', function () {

    $this->get('/supplier-requests')
        ->assertRedirect('/login');

    $user = \App\Models\User::factory()->create();

    $this->actingAs($user)
        ->get('/supplier-requests')
        ->assertSee('Supplier Requests');
});
