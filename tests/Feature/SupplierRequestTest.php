<?php

test('only buyers can see the supplier requests', function () {

    $this->get('/supplier-requests')
        ->assertRedirect('/login');

    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    $this->actingAs($user)
        ->get('/supplier-requests')
        ->assertSee(__('Supplier Requests'));
});
