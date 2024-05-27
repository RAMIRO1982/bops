<?php

test('show the chat list', function () {
    // Given we have two users that made messages in a chat
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    \App\Models\ChatMessage::factory()->create([
        'user_id' => $user->id,
        'chat_id' => $chat->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $lastMessage = \App\Models\ChatMessage::factory()->create([
        'user_id' => $recipient->id,
        'chat_id' => $chat->id
    ]);

    // When the user access the chat list, it should see the message
    \Pest\Laravel\actingAs($user);
    \Pest\Livewire\livewire(\App\Livewire\ChatList::class)
        ->assertSee($chat->getRecipient()->name)
        ->assertSee(Str::substr($chat->messages->last()->message, 0, 20).'...')
        ->assertSee($chat->messages->last()->created_at->diffForHumans());
});

test('when the user click a chat, an event should be triggered', function () {
    // Given we have two users that made messages in a chat
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    \App\Models\ChatMessage::factory()->create([
        'user_id' => $user->id,
        'chat_id' => $chat->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $lastMessage = \App\Models\ChatMessage::factory()->create([
        'user_id' => $recipient->id,
        'chat_id' => $chat->id
    ]);

    // When the user click the chat, an event should be triggered
    \Pest\Laravel\actingAs($user);
    \Pest\Livewire\livewire(\App\Livewire\ChatList::class)
        ->call('selectChat', $chat->id)
        ->assertDispatched('chat-selected');
});
