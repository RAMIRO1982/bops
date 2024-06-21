<?php

test('see supplier request details', function () {
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $coverage = \App\Models\Coverage::factory()->create();
    $supplierRequest->coverages()->attach($coverage);

    $activity = \App\Models\Activity::factory()->create();
    $supplierRequest->activities()->attach($activity);

    \Pest\Laravel\actingAs($supplierRequest->user);

    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->assertSee(__('Request Details'))
        ->assertSee($supplierRequest->required_product)
        ->assertSee($supplierRequest->coverages->first()->coverageable->name)
        ->assertSee($supplierRequest->purchase_email)
        ->assertSee($supplierRequest->activities()->first()->description)
        ->assertSee(\App\Models\SupplierRequest::getRequestTypes()[$supplierRequest->request_type])
        ->assertSee($supplierRequest->description);
});

test('see supplier request suggestions', function () {
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id
    ]);

    \Pest\Laravel\actingAs($supplierRequest->user);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->set('showModal', true)
        ->assertSee(__('Supplier information'))
        ->assertSee($suggestion->company)
        ->assertSee($suggestion->email)
        ->assertSee($suggestion->phone)
        ->assertSee(__(\App\Models\RequestSuggestion::getKnowTypes()[$suggestion->known]))
        ->assertSee($suggestion->website)
        ->assertSee($suggestion->description)
        ->assertSee($suggestion->user->name)
        ->assertSee($suggestion->user->company->name)
        ->assertSee($suggestion->created_at->diffForHumans());
});

it('buyers can ask for help if they do not found suppliers', function () {
    // Given a buyer and a supplier request
    $need = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $buyer = \App\Models\User::factory()->create([
        'need_id' => $need->id
    ]);
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $buyer->id,
        'sos' => 0
    ]);

    // When visit the supplier request, the buyer can ask for help
    \Pest\Laravel\actingAs($buyer);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->assertSee(__('Send your request to our advisors to receive extra help'))
        ->call('askForHelp')
        ->assertSee(__('One of our advisors will contact you shortly to provide you with support'));
});

test('a buyer should see "Send message to whoever recommended" button under the user who recommended', function () {

    // Given a supplier request and a suggestion
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $buyer->id
    ]);

    \Pest\Laravel\actingAs($supplierRequest->user);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->set('showModal', true)
        ->assertSee(__('Send message to whoever recommended'))
        ->assertSee(route('chat.open', [$suggestion->user_id]));
});

test('user should not see "Send message to whoever recommended" button under the user who recommended if he is that user', function () {

    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    // Given a supplier request and a suggestion
    $supplierRequest = \App\Models\SupplierRequest::factory()->create([
        'user_id' => $buyer->id
    ]);


    $suggestion = \App\Models\RequestSuggestion::factory()->create([
        'supplier_request_id' => $supplierRequest->id,
        'user_id' => $buyer->id
    ]);

    \Pest\Laravel\actingAs($supplierRequest->user);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->set('showModal', true)
        ->assertDontSee(__('Send message to whoever recommended'))
        ->assertDontSee(route('chat.open', [$suggestion->user_id]));
});

test('a buyer can contact the suggested supplier pressing the button "Contact supplier"', function () {

    // Given a supplier request and a suggestion
    $supplierRequest = \App\Models\SupplierRequest::factory()->create();

    $needs = \App\Models\Need::factory()->create(['type' => 'buyer']);
    $buyer = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    $suggestion = \App\Models\RequestSuggestion::factory()
        ->recycle($supplierRequest)
        ->recycle($buyer)
        ->create(['contact_supplier' => false]);

    \Pest\Laravel\actingAs($supplierRequest->user);
    \Pest\Livewire\livewire(\App\Livewire\SupplierRequestSuggestions::class, ['supplierRequest' => $supplierRequest])
        ->set('showModal', true)
        ->assertSee(__('Contact supplier'))
        ->call('contactSupplier', $suggestion->id)
        ->assertDispatched('notify');

    $this->assertEquals($suggestion->refresh()->contact_supplier, 1);
});
