<?php

use App\Livewire\ChatSearcher;

use function Pest\Livewire\livewire;

it('see the searched word', function () {
    // Given a chat, a user and 2 messages
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    $message1 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Hello, how are you?',
    ]);

    $message2 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'I am fine, thank you!',
    ]);

    \Pest\Laravel\actingAs($user);

    // When "fine" is searched, it appears in the search list
    livewire(ChatSearcher::class)
        ->set('inputSearch', 'fine')
        ->assertSet('inputSearch', 'fine')
        ->call('search')
        ->assertSeeHtml("I am <span class='bg-green-400 font-extrabold'>fine</span>, thank you!");
});

it('message can be selected from the list', function () {
    // Given chat, 2 users and 2 messages
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    $message1 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id,
        'message' => 'Hello, how are you?',
    ]);

    $message2 = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'message' => 'I am fine, thank you!',
    ]);

    \Pest\Laravel\actingAs($user);

    // When a message is clicked in the list, it should be dispatched to the ChatBox component
    livewire(ChatSearcher::class)
        ->call('setMessage', $message1->id)
        ->assertDispatched('show-chat-message', $message1->id);
});
