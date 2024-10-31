<?php

use App\Models\Chat;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->recipient = User::factory()->create();

    $this->chat = Chat::factory()->create();
    $this->chat->users()->attach([$this->user->id, $this->recipient->id]);

});

test('the method getRecipient return the user that is not logged', function () {
    // Given we have a chat with two users
    actingAs($this->user);

    // When we call the method getRecipient
    $this->recipientFromChat = $this->chat->getRecipient();

    // Then we should get the user that is not logged
    expect($this->recipientFromChat->id)->toBe($this->recipient->id);
});

test('every time a message is created, the chat updated_at date is updated', function () {
    // Given we have a chat with two users
    $initialUpdatedAt = $this->chat->updated_at->format('Y-m-d H:i:s');

    // When we create a message
    $this->chat->messages()->create([
        'user_id' => $this->user->id,
        'content' => 'Hello World',
    ]);

    $lastUpdatedAt = $this->chat->refresh()->updated_at->format('Y-m-d H:i:s');

    // Then the chat updated_at date should be updated
    expect($initialUpdatedAt)->not->toBe($lastUpdatedAt);
});
