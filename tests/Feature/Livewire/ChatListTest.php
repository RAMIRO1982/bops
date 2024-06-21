<?php

test('show the chat list', function () {
    // Given we have two users that made messages in a chat
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);
    $chat->load(['users' => ['position', 'company']]);

    $firstMessage = \App\Models\ChatMessage::factory()->create([
        'user_id' => $user->id,
        'chat_id' => $chat->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $lastMessage = \App\Models\ChatMessage::factory()->create([
        'user_id' => $recipient->id,
        'chat_id' => $chat->id
    ]);

    \Pest\Laravel\actingAs($user);

    // When the user should see the last message
    \Pest\Livewire\livewire(\App\Livewire\ChatList::class)
        ->assertSee($chat->getRecipient()->name)
        ->assertSee($chat->getRecipient()->position->name)
        ->assertSee($chat->getRecipient()->company->name)
        ->assertDontSee($firstMessage->message)
        ->assertDontSee($firstMessage->created_at->diffForHumans())
        ->assertSee($lastMessage->message)
        ->assertSee($lastMessage->created_at->diffForHumans());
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
    ]);

    // When the user click the chat, an event should be triggered
    \Pest\Laravel\actingAs($user);
    \Pest\Livewire\livewire(\App\Livewire\ChatList::class)
        ->call('selectChat', $chat->id)
        ->assertDispatched('chat-selected');
});
