<?php

use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    $this->user = User::factory()->buyer()->create();
});

test('only buyers can see the supplier requests', function () {

    get(route('supplier-requests.index'))
        ->assertRedirect('/login');

    actingAs($this->user)
        ->get(route('supplier-requests.index'))
        ->assertSee(__('Request a supplier'));
});

it('when the user clicked a suggestion in the notification modal, should appeared the current modal with the suggestion', function () {
    // Given we have a buyer that made a supplier request and a suggestion to that request
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $this->user->id,
    ]);

    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id,
    ]);

    // When the user clicked the suggestion in the notification modal, the current modal should appear with the suggestion
    \Pest\Laravel\actingAs($this->user);
    $this->get(route('supplier-requests.index').'?request_numbers[0]='.$supplierRequest->id.'&request_suggestion_id='.$suggestion->id)
        ->assertSee($suggestion->description);
});
