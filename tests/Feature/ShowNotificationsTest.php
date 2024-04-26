<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('given a request suggestion, a link to the suggestion should be shown', function () {
    // Given we have a buyer that made a supplier request and a suggestion to that request
    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer'
    ]);
    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $user->id
    ]);

    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id
    ]);

    // Then the suggestion link should be shown in the notifications modal
    \Pest\Laravel\actingAs($user);
    \Pest\Livewire\livewire(\App\Livewire\ShowNotifications::class)
        ->assertSee(route('supplier-requests.index').'?request_numbers[0]='.$supplierRequest->id.'&request_suggestion_id='.$suggestion->id);

});
