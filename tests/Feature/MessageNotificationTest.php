<?php

use App\Models\ChatMessage;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

test('when the user has messages, the number of messages should appear', function () {
    // Given a user with messages
    $user = User::factory()->create();
    ChatMessage::factory(3)->recycle($user)->create();

    // When the user is logged in
    actingAs($user);

    // Then the number of messages should appear
    livewire(\App\Livewire\ChatCounter::class)
        ->assertSee(3);
});
