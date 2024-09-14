<?php

test('only sellers can see the seller community page', function () {

    $this->get(route('seller-opportunities.index'))
        ->assertRedirect('/login');

    $user = \App\Models\User::factory()->seller()->create();

    $this->actingAs($user)
        ->get(route('seller-opportunities.index'))
        ->assertSee(__('Latest requests'));
});
