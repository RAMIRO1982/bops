<?php

use App\Models\User;

test('only buyers can see the buyer community page', function () {

    $this->get(route('buyer-communities.index'))
        ->assertRedirect('/login');

    $user = User::factory()->buyer()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Buyers are asking for supplier recommendations'));
});
