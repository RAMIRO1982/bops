<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('show modal to continue completing company information', function () {
    // Given a user and an incomplete company
    $user = \App\Models\User::factory()->create();
    \App\Models\Company::factory()->create([
        'user_id' => $user->id,
        'active_registration_form' => 2,
    ]);

    // When visiting the home page, then the modal should be shown
    $this->actingAs($user)
        ->get(route('home'))
        ->assertSee('Complete your company information');
});
