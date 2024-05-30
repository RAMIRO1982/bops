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

test('when a user select a chat, an "chat-scroll-to-bottom" event should be dispatch and the messages should appear in the chat box',
    function () {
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

        // When the user click on the chat list, chat-scroll-to-bottom event should be dispatch and the messages should appear
        \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
            ->dispatch('chat-selected', $chat->id)
            ->assertSee($recipient->name)
            ->assertSee($message1->message)
            ->assertSee($message2->message);
    });

test('when a chat is selected by chat/open url, an "chat-scroll-to-bottom" event should be dispatch and the messages should appear in the chat box',
    function () {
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

        // When the user access the chat page, chat-scroll-to-bottom event should be dispatch and the messages should appear
        \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
            ->set('chatId', $chat->id)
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

    // When the user access the chat page, send a message and the message should appear
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        ->set('chatId', $chat->id)
        ->set('newMessage', 'Hello, how are you?')
        ->call('sendMessage')
        ->assertDispatched('chat-scroll-to-bottom')
        ->assertSee('Hello, how are you?');
});

test('when arrive the event "show-chat-message", the chat should show the message with no message above ', function () {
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

    $message3 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Ok, see you later!'
    ]);

    $message4 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Bye!'
    ]);

    $message5 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Wait a minute!'
    ]);

    $message6 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'What?'
    ]);

    $message7 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'I have something to tell you!'
    ]);

    $message8 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Tell me!'
    ]);

    $message9 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'I am going to travel'
    ]);

    $message10 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Where?'
    ]);

    $message11 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'To the beach'
    ]);

    $message12 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Nice!'
    ]);

    \Pest\Laravel\actingAs($user);

    // When the user access the chat page and select the event show-chat-message with the message 6
    \Pest\Livewire\livewire(\App\Livewire\ChatBox::class)
        ->dispatch('show-chat-message', $message4->id)
        ->assertDispatched('chat-scroll-to-top')
        // Then the chat messages should appear
        ->assertSee($recipient->name)
        ->assertDontSee($message1->message)
        ->assertDontSee($message2->message)
        ->assertSee($message4->message)
        ->assertSee($message6->message)
        ->assertSee($message8->message)
        ->assertSee($message10->message)
        ->assertSee($message12->message);
});
