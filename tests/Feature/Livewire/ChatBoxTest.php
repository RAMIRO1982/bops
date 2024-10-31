<?php

use App\Livewire\ChatBox;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    actingAs($this->user);
});

test('when there is no chat selected, message "Select a chat to start talking." should appear', function () {
    // Given a logged user, when the user access the chat page, but no chat is selected, then the message "Select a chat to start talking." should appear
    livewire(ChatBox::class)
        ->assertSee(__('Select a chat to start talking'));
});

test('when a user select a chat, an "chat-scroll-to-bottom" event should be dispatch and the messages should appear in the chat box',
    function () {
        // Given a logged user, a recipient and a chat with messages
        $recipient = User::factory()->create();

        $chat = Chat::factory()->create();
        $chat->users()->attach([$this->user->id, $recipient->id]);

        $message1 = ChatMessage::factory()
            ->recycle($this->user)
            ->create([
                'chat_id' => $chat->id,
                'message' => 'Hello, how are you?',
            ]);

        $message2 = ChatMessage::factory()
            ->create([
                'chat_id' => $chat->id,
                'user_id' => $recipient->id,
                'message' => 'I am fine, thank you!',
            ]);

        // When the user click on the chat list, chat-scroll-to-bottom event should be dispatch and the messages should appear
        livewire(ChatBox::class)
            ->dispatch('chat-selected', $chat->id)
            ->assertSee($recipient->name)
            ->assertSee($message1->message)
            ->assertSee($message2->message);
    });

test('when a chat is selected by chat/open url, an "chat-scroll-to-bottom" event should be dispatch and the messages should appear in the chat box',
    function () {
        // Given a logged user, a recipient and a chat with messages

        $recipient = User::factory()->create();

        $chat = Chat::factory()->create();
        $chat->users()->attach([$this->user->id, $recipient->id]);

        $message1 = ChatMessage::factory()
            ->recycle($this->user)
            ->create([
                'chat_id' => $chat->id,
                'message' => 'Hello, how are you?',
            ]);

        $message2 = ChatMessage::factory()->create([
            'chat_id' => $chat->id,
            'user_id' => $recipient->id,
            'message' => 'I am fine, thank you!',
        ]);

        // When the user access the chat page, chat-scroll-to-bottom event should be dispatch and the messages should appear
        livewire(ChatBox::class, ['chat' => $chat])
            ->assertSee($recipient->name)
            ->assertSee($message1->message)
            ->assertSee($message2->message);
    });

test('the user should be able to send a message', function () {
    // Given a logged user, a recipient and a chat

    $recipient = User::factory()->create();

    $chat = Chat::factory()->create();
    $chat->users()->attach([$this->user->id, $recipient->id]);

    ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'Hi, how are you?',
        ]);

    // When the user access the chat page, send a message and the message should appear
    livewire(ChatBox::class, ['chat' => $chat])
        ->set('newMessage', 'Hello, how are you?')
        ->call('sendMessage')
        ->assertDispatched('chat-scroll-to-bottom')
        ->assertSee('Hello, how are you?');
});

test('when arrive the event "show-chat-message", the chat should show the message with no message above ', function () {
    // Given a logged user, a recipient and a chat with messages

    $recipient = User::factory()->create();

    $chat = Chat::factory()->create();
    $chat->users()->attach([$this->user->id, $recipient->id]);

    $message1 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'Hello, how are you?',
        ]);

    $message2 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'I am fine, thank you!',
    ]);

    $message3 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'Ok, see you later!',
        ]);

    $message4 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Bye!',
    ]);

    $message5 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'Wait a minute!',
        ]);

    $message6 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'What?',
    ]);

    $message7 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'I have something to tell you!',
        ]);

    $message8 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Tell me!',
    ]);

    $message9 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'I am going to travel',
        ]);

    $message10 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Where?',
    ]);

    $message11 = ChatMessage::factory()
        ->recycle($this->user)
        ->create([
            'chat_id' => $chat->id,
            'message' => 'To the beach',
        ]);

    $message12 = ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'Nice!',
    ]);

    // When the user access the chat page and select the event show-chat-message with the message 6
    livewire(ChatBox::class)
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
