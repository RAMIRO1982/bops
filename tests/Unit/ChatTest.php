<?php

test('the method getRecipient return the user that is not logged', function () {
    // Given we have a chat with two users
    $user = \App\Models\User::factory()->create();
    $recipient = \App\Models\User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    \Pest\Laravel\actingAs($user);

    // When we call the method getRecipient
    $recipientFromChat = $chat->getRecipient();

    // Then we should get the user that is not logged
    expect($recipientFromChat->id)->toBe($recipient->id);
});
