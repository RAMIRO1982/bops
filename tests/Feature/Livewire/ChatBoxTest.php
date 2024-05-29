<?php

test('when there is no chat selected, message "Select a chat to start talking." should appear', function () {
    // Given a logged user
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When the user access the chat page, but no chat is selected
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        // Then the message "Select a chat to start talking." should appear
        ->assertSee(__('Select a chat to start talking'));
});

test('when a chat is selected by event, the chat messages should appear', function () {
    // Given a logged user, a recipient and a chat with messages
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    $message1 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Hello, how are you?'
    ]);

    $message2 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'I am fine, thank you!'
    ]);

    \Pest\Laravel\actingAs($user);

    // When the user access the chat page and select the chat
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        ->dispatch('chat-selected', $chat->id)
        // Then the chat messages should appear
        ->assertSee($recipient->name)
        ->assertSee($message1->message)
        ->assertSee($message2->message);
});

test('when a chat is selected by url, the chat messages should appear', function () {
    // Given a logged user, a recipient and a chat with messages
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    $message1 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Hello, how are you?'
    ]);

    $message2 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'I am fine, thank you!'
    ]);

    \Pest\Laravel\actingAs($user);

    // When the user access the chat page and select the chat
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        ->set('chatId', $chat->id)
        // Then the chat messages should appear
        ->assertSee($recipient->name)
        ->assertSee($message1->message)
        ->assertSee($message2->message);
});

test('the user should be able to send a message', function () {
    // Given a logged user, a recipient and a chat
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Hi, how are you?'
    ]);

    \Pest\Laravel\actingAs($user);

    // When the user access the chat page and select the chat
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        ->set('chatId', $chat->id)
        // And the user sends a message
        ->set('newMessage', 'Hello, how are you?')
        ->call('sendMessage')
        // Then the message should appear
        ->assertSee('Hello, how are you?');
});
