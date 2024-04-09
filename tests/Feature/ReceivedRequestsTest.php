<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Sellers have a received request profile page', function () {
    //Given we have a seller
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);
    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    //When the seller tries to see the received request profile page
    \Pest\Laravel\actingAs($user);
    $response = $this->get('/received-requests');

    //Then the seller should be able to see the received request profile page
    $response
        ->assertStatus(200)
        ->assertSee('Received Requests');
});

test('if a buyer try to see the received request profile page, is redirected to login', function () {
    //Given we have a buyer
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);
    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    //When the buyer tries to see the received request profile page
    \Pest\Laravel\actingAs($user);
    $response = $this->get('/received-requests');

    //Then the buyer should be redirected to log in
    $response
        ->assertStatus(302)
        ->assertRedirect('/login');
});
