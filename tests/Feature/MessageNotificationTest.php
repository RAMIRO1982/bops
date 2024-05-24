<?php

test('when the user has messages, the number of messages should appear', function () {
    // Given a user with messages
    $user = \App\Models\User::factory()->create();
    \App\Models\Message::factory()->count(3)->create([
        'user_id' => $user->id
    ]);

    // When the user is logged in
    \Pest\Laravel\actingAs($user);

    // Then the number of messages should appear
    \Pest\Livewire\livewire(\App\Livewire\MessageNotification::class)
        ->assertSee(3)
        ->assertSee(__('Messages'));
});

test('when the user click the icon, the chat should be open', function () {

    // Given a user with messages
    $user = \App\Models\User::factory()->create();
    \App\Models\Message::factory()->count(3)->create([
        'user_id' => $user->id
    ]);

    // When the user is logged in
    \Pest\Laravel\actingAs($user);

    // Then the chat should be open
    \Pest\Livewire\livewire(\App\Livewire\MessageNotification::class)
        ->call('showMessages')
        ->assertDispatched('show-messages');
});
