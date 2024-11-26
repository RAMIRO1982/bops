<?php

use App\Events\SupplierRequestSuggestedEvent;
use App\Livewire\ShowNotifications;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

test('given a request suggestion, a link to the suggestion should be shown', function () {
    // Given we have a buyer that made a supplier request and a suggestion to that request
    $user = User::factory()->buyer()->create();
    $supplierRequest = SupplierRequest::factory()->recycle($user)->active()->create();
    $suggestion = RequestSuggestion::factory()->recycle($supplierRequest)->create();

    // Then the suggestion link should be shown in the notifications modal
    actingAs($user);
    livewire(ShowNotifications::class)
        ->assertSee(route('supplier-requests.show', $supplierRequest).'?request_suggestion_id='.$suggestion->id);
});

test('when the bell counter is clicked, the notifications modal should be shown and the bell counter should be reset', function () {
    // Given we have a user that has unread notifications
    $buyer = User::factory()->buyer()->create();
    $supplierRequest = SupplierRequest::factory()->recycle($buyer)->active()->create();
    RequestSuggestion::factory()->recycle($supplierRequest)->create();

    actingAs($buyer);

    // When the bell counter is clicked, then the notifications modal should be shown and the bell counter should be reset
    Event::fake();

    livewire(ShowNotifications::class)
        ->dispatch('show-notifications', $buyer->id)
        ->assertSet('showModal', true);

    Event::assertDispatched(SupplierRequestSuggestedEvent::class);
});
