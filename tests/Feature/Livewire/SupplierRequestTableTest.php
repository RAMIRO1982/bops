<?php

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = \App\Models\Coverage::factory(3)->create();
    $this->segments = \App\Models\Segment::factory(3)->create();
});

it('given a the supplier request and the supplier request owner, the supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // the supplier request of the logged user should appear in the livewire component
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee($loggedUserSupplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a supplier request id is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a supplier request id is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $loggedUserSupplierRequest->id, 'request_numbers')
        ->assertSee($loggedUserSupplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', \Carbon\Carbon::now()->subMonths(4)->format('d/m/Y').' - '.\Carbon\Carbon::now()->format('d/m/Y'), 'date_ranges')
        ->assertSee($loggedUserSupplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $segments = \App\Models\Segment::factory()->count(2)->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);
    $loggedUserSupplierRequest->segments()->attach($segments[0]->id);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();
    $otherSupplierRequest->segments()->attach($segments[1]->id);

    \Pest\Laravel\actingAs($user);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $segments[0]->id, 'segments')
        ->assertSee($segments[0]->name)
        ->assertDontSee($segments[1]->name);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $loggedUserSupplierRequest->coverages()->attach($coverage);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSee($loggedUserSupplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a supplier request required_product is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a required_product is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $loggedUserSupplierRequest->required_product, 'required_products')
        ->assertSee($loggedUserSupplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();

    $loggedUserSupplierRequest = \App\Models\SupplierRequest::factory()
        ->create(['user_id' => $user->id]);

    $loggedUserSupplierRequest->coverages()->attach($coverage);

    $otherSupplierRequest = \App\Models\SupplierRequest::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When a required_product is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->set('request_numbers', [$loggedUserSupplierRequest->id])
        ->set('date_ranges', [\Carbon\Carbon::now()->subDay()->format('d/m/Y').' - '.\Carbon\Carbon::now()->format('d/m/Y')])
        ->set('segments', [$loggedUserSupplierRequest->segment_id])
        ->set('coverages', [$loggedUserSupplierRequest->coverages->first()->id])
        ->set('required_products', [$loggedUserSupplierRequest->required_product])
        ->assertSet('request_numbers', [$loggedUserSupplierRequest->id])
        ->assertSet('date_ranges', [\Carbon\Carbon::now()->subDay()->format('d/m/Y').' - '.\Carbon\Carbon::now()->format('d/m/Y')])
        ->assertSet('segments', [$loggedUserSupplierRequest->segment_id])
        ->assertSet('coverages', [$loggedUserSupplierRequest->coverages->first()->id])
        ->assertSet('required_products', [$loggedUserSupplierRequest->required_product])
        ->dispatch('clear-filters')
        ->assertSet('request_numbers', [])
        ->assertSet('date_ranges', [])
        ->assertSet('segments', [])
        ->assertSet('coverages', [])
        ->assertSet('required_products', []);
});

it('if a supplier request is active, should appeared the state and the remaining time ', function () {
    // Given a buyer with a supplier request
    $buyer = \App\Models\User::factory()->buyer()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->recycle($buyer)->active()->create();
    \Pest\Laravel\actingAs($buyer);

    // Then the state and the remaining time should appear on the supplier request table
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee(__(Str::ucfirst(__($supplierRequest->state))));
});

it('if a supplier request is finished, should appeared the state and the closed time ', function () {
    // Given a buyer with a supplier request
    $buyer = \App\Models\User::factory()->buyer()->create();
    $supplierRequest = \App\Models\SupplierRequest::factory()->recycle($buyer)->finished()->create();
    \Pest\Laravel\actingAs($buyer);

    // Then the state and the remaining time should appear on the supplier request table
    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee(__(Str::ucfirst(__($supplierRequest->state))))
        ->assertSee($supplierRequest->closed_at->format('d/m/Y H:i'));
});

it('a buyer cannot reactivate or edit finished supplier request', function () {
    // Given a buyer with a finished supplier request
    $buyer = \App\Models\User::factory()->buyer()->create();
    \App\Models\SupplierRequest::factory()->recycle($buyer)->finished()->create();

    // Then the buyer should not see the reactivation button
    \Pest\Laravel\actingAs($buyer);

    livewire(\App\Livewire\SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertDontSee(__('Closing date'));
});

todo('When a supplier request is closed, the buyer should see the rating button');
todo('When a supplier request is closed and the buyer already rated the supplier, the buyer should see the rating button with the rating value');
