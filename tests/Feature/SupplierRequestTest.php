<?php

test('only buyers can see the supplier requests', function () {

    $this->get('/supplier-requests')
        ->assertRedirect('/login');

    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    $this->actingAs($user)
        ->get('/supplier-requests')
        ->assertSee(__('Supplier Requests'));
});

it('when the user clicked a suggestion in the notification modal, should appeared the current modal with the suggestion', function () {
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

    // When the user clicked the suggestion in the notification modal, the current modal should appear with the suggestion
    \Pest\Laravel\actingAs($user);
    $this->get(route('supplier-requests.index').'?request_numbers[0]='.$supplierRequest->id.'&request_suggestion_id='.$suggestion->id)
        ->assertSee($suggestion->description);
});
