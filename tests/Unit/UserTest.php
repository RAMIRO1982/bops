<?php

namespace Tests\Unit;

use App\Models\Chat;
use App\Models\RequestSuggestion;
use App\Models\Segment;
use App\Models\User;

it('When a user can be deleted', function () {

    // Given a user with a purchasing segment, rating, supplier request, company and request suggestion
    $user = User::factory()->create();
    $user->purchasingSegments()->attach(Segment::factory()->create()->id);

    \App\Models\Review::factory()->create([
        'user_id' => $user->id
    ]);

    \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    RequestSuggestion::factory()->create([
        'user_id' => $user->id
    ]);

    $user->company->update([
        'user_id' => $user->id
    ]);

    $chat = Chat::factory()->create();
    $user->chats()->attach($chat->id);

    // When the user is deleted
    $user->delete();

    // Then the relationship with purchasing segment, rating, supplier request and company should be deleted
    $this->assertDatabaseMissing('segment_user', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('reviews', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('supplier_requests', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('companies', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('chat_user', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('chats', [
        'id' => $chat->id,
    ]);
});

it('user can be administrators', function () {
    // Given a user
    $user = User::factory()->create();

    // Then the user cannot access to the admin panel
    expect($user->admin)->toBeFalse();

    // When the user is an administrator
    $user->update(['admin' => true]);

    // Then the user can access to the admin panel
    expect($user->admin)->toBeTrue();
});

it('leftReview method returns if the user left a review to a company', function () {
    // Given a user, a company and a review
    $user = User::factory()->create();
    $company = \App\Models\Company::factory()->create();

    \App\Models\Review::factory()->create([
        'user_id' => $user->id,
        'company_id' => $company->id
    ]);

    // When we call getReview method
    $userReview = $user->leftReview($company->id);

    // Then it should return the review of the user
    $this->assertTrue($userReview);
});

test('unreadMessages method should return the user unread messages', function () {
    // Given two users with unread messages
    $user = User::factory()->create();
    $recipient = User::factory()->create();

    $chat = \App\Models\Chat::factory()->create();
    $chat->users()->attach([$user->id, $recipient->id]);

    $userMessage = \App\Models\ChatMessage::factory()->create([
        'chat_id' => $chat->id,
        'user_id' => $user->id
    ]);

    \App\Models\ChatMessage::factory()->count(3)->create([
        'chat_id' => $chat->id,
        'user_id' => $recipient->id,
        'read_at' => null
    ]);

    // When we call the unreadMessages method
    $unreadMessages = $user->unreadMessages()->count();

    // Then it should return the number of unread messages
    $this->assertEquals(3, $unreadMessages);
});
