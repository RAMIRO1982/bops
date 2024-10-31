<?php

use App\Livewire\ChatList;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

test('show the chat list', function () {
    // Given we have two users that made messages in a chat
    $user = User::factory()->create();
    $recipient = User::factory()->create();

    $chat = Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);
    $chat->load(['users' => ['position', 'company']]);

    $firstMessage = ChatMessage::factory()->create([
        'user_id' => $user->id,
        'chat_id' => $chat->id,
        'created_at' => now()->subMinutes(5),
    ]);

    $lastMessage = ChatMessage::factory()->create([
        'user_id' => $recipient->id,
        'chat_id' => $chat->id,
    ]);

    actingAs($user);

    // When the user should see the last message
    livewire(ChatList::class)
        ->assertSee($chat->getRecipient()->name)
        ->assertSee($chat->getRecipient()->company->name)
        ->assertDontSee($firstMessage->message)
        ->assertDontSee($firstMessage->created_at->diffForHumans())
        ->assertSee($lastMessage->message)
        ->assertSee($lastMessage->created_at->diffForHumans());
});

test('when the user click a chat, an event should be triggered', function () {
    // Given we have two users that made messages in a chat
    $user = User::factory()->create();
    $recipient = User::factory()->create();

    $chat = Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    ChatMessage::factory()->create([
        'user_id' => $user->id,
        'chat_id' => $chat->id,
    ]);

    // When the user click the chat, an event should be triggered
    actingAs($user);
    livewire(ChatList::class)
        ->call('selectChat', $chat->id)
        ->assertDispatched('chat-selected');
});
