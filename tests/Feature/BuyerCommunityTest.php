<?php

test('only buyers can see the buyer community page', function () {

    $this->get(route('buyer-communities.index'))
        ->assertRedirect('/login');

    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Buyers are asking for supplier recommendations'));
});
