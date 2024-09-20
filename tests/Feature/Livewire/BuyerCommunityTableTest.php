<?php

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = \App\Models\User::factory()->create();
    \Pest\Laravel\actingAs($this->user);
});

it('given supplier requests, the supplier request should appear on the list', function () {

    // Given a user and 2 supplier requests
    $supplierRequests = \App\Models\SupplierRequest::factory()->count(2)->create([
        'network_buyers' => true
    ]);

    // the supplier request should appear in the livewire component
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->assertSee($supplierRequests[0]->required_product)
        ->assertSee($supplierRequests[1]->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $todaySupplierRequest = \App\Models\SupplierRequest::factory()->create([
        'created_at' => \Carbon\Carbon::now(),
        'network_buyers' => true,
    ]);

    $yesterdaySupplierRequest = \App\Models\SupplierRequest::factory()->create([
        'created_at' => \Carbon\Carbon::now()->subDay(),
        'network_buyers' => true,
    ]);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->call('addFilter', \Carbon\Carbon::now()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y'), 'date_ranges')
        ->assertSet('date_ranges', [\Carbon\Carbon::now()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y')])
        ->assertSee($todaySupplierRequest->required_product)
        ->assertDontSee($yesterdaySupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $segment = \App\Models\Segment::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);
    $supplierRequest1->segments()->attach($segment->id);

    $supplierRequest2 = \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->call('addFilter', $supplierRequest1->segments->first()->id, 'segments')
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $coverage = \App\Models\Coverage::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);

    $supplierRequest1->coverages()->attach($coverage->id);

    $supplierRequest2 = \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $coverage = \App\Models\Coverage::factory()->create();
    $segment = \App\Models\Segment::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);
    $supplierRequest1->coverages()->attach($coverage);
    $supplierRequest1->segments()->attach($segment);

    \App\Models\SupplierRequest::factory()->create([
        'network_buyers' => true,
    ]);

    // When the clean filters button is clicked, no filter is set
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->set('date_ranges', [\Carbon\Carbon::now()->subDay()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y')])
        ->assertSet('date_ranges', [\Carbon\Carbon::now()->subDay()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y')])
        ->set('segments', [$supplierRequest1->segments->first()->id])
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->set('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->dispatch('clear-filters')
        ->assertSet('date_ranges', [])
        ->assertSet('segments', [])
        ->assertSet('coverages', []);
});

it('buyers cannot enter recommendations if the supplier request is finished', function () {
    // Given a buyer and a supplier request
    $supplierRequest = \App\Models\SupplierRequest::factory()->finished()->create([
        'network_buyers' => true,
    ]);

    // Then the buyer cannot enter recommendations
    livewire(\App\Livewire\BuyerCommunityTable::class)
        ->assertDontSee(__('Enter recommendation'));

});
