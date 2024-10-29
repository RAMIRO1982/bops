<?php

use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;

test('buyers can create a publication', function () {
    $user = User::factory()->buyer()->create();

    actingAs($user);

    Volt::test('create-buyer-publication')
        ->assertSee(__('How to negotiate with technology suppliers?'))
        ->assertSee(__('Post'))
        ->set('post', 'How to negotiate with technology suppliers?')
        ->call('save')
        ->assertDispatched('post-buyer-publication');

    $this->assertDatabaseHas('buyer_publications', [
        'user_id' => $user->id,
        'content' => 'How to negotiate with technology suppliers?',
    ]);
});
