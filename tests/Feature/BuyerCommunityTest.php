<?php

test('only buyers can see the buyer community page', function () {

    $this->get(route('buyer-communities.index'))
        ->assertRedirect('/login');

    $user = \App\Models\User::factory()->buyer()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Buyers are asking for supplier recommendations'));
});
