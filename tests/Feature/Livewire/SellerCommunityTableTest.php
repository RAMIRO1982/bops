<?php

use function Pest\Livewire\livewire;

it('given supplier requests, the supplier request should appear on the list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(2)->create([
        'related_suppliers' => true,
    ]);

    \Pest\Laravel\actingAs($user);

    // the supplier request should appear in the livewire component
    livewire(\App\Livewire\SellerCommunityTable::class)
        ->assertSee($supplierRequests[0]->required_product)
        ->assertSee($supplierRequests[1]->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();

    $todaySupplierRequest = \App\Models\SupplierRequest::factory()->create([
        'created_at' => \Carbon\Carbon::now(),
        'related_suppliers' => true,
    ]);

    $yesterdaySupplierRequest = \App\Models\SupplierRequest::factory()->create([
        'created_at' => \Carbon\Carbon::now()->subDay(),
        'related_suppliers' => true,
    ]);

    \Pest\Laravel\actingAs($user);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SellerCommunityTable::class)
        ->call('addFilter', \Carbon\Carbon::now()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y'), 'date_ranges')
        ->assertSet('date_ranges', [\Carbon\Carbon::now()->format('d/m/Y').' - '. \Carbon\Carbon::now()->format('d/m/Y')])
        ->assertSee($todaySupplierRequest->required_product)
        ->assertDontSee($yesterdaySupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $segment = \App\Models\Segment::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);
    $supplierRequest1->segments()->attach($segment->id);

    $supplierRequest2 = \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);

    \Pest\Laravel\actingAs($user);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SellerCommunityTable::class)
        ->call('addFilter', $supplierRequest1->segments->first()->id, 'segments')
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);
    $supplierRequest1->coverages()->attach($coverage->id);

    $supplierRequest2 = \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);

    \Pest\Laravel\actingAs($user);

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(\App\Livewire\SellerCommunityTable::class)
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $user = \App\Models\User::factory()->create();
    $coverage = \App\Models\Coverage::factory()->create();
    $segment = \App\Models\Segment::factory()->create();

    $supplierRequest1 = \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);
    $supplierRequest1->coverages()->attach($coverage);
    $supplierRequest1->segments()->attach($segment);

    \App\Models\SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);

    \Pest\Laravel\actingAs($user);

    // When the clean filters button is clicked, no filter is set
    livewire(\App\Livewire\SellerCommunityTable::class)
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

it('sellers cannot apply to finished supplier requests', function () {
    // Given a seller and a supplier request
    $supplierRequest = \App\Models\SupplierRequest::factory()->finished()->create([
        'related_suppliers' => true,
    ]);

    $user = \App\Models\User::factory()->seller()->create();

    \Pest\Laravel\actingAs($user);

    // Then the buyer cannot enter recommendations
    livewire(\App\Livewire\SellerCommunityTable::class)
        ->assertDontSee(__('Apply as a supplier'));

});
