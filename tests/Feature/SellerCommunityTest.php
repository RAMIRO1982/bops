<?php

test('only sellers can see the seller community page', function () {

    $this->get(route('seller-opportunities.index'))
        ->assertRedirect('/login');

    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    $this->actingAs($user)
        ->get(route('seller-opportunities.index'))
        ->assertSee(__('Latest requests'));
});
