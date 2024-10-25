<?php

use App\Livewire\SellerCommunityTable;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;
use Carbon\Carbon;
use function Pest\Livewire\livewire;
use function Pest\Laravel\actingAs;

it('given supplier requests, the supplier request should appear on the list', function () {

    // Given a user and 2 supplier requests
    $user = User::factory()->create();

    $supplierRequests = SupplierRequest::factory(2)->create([
        'related_suppliers' => true
    ]);

    actingAs($user);

    // the supplier request should appear in the livewire component
    livewire(SellerCommunityTable::class)
        ->assertSee($supplierRequests[0]->required_product)
        ->assertSee($supplierRequests[1]->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = User::factory()->create();

    $todaySupplierRequest = SupplierRequest::factory()->create([
        'created_at' => Carbon::now(),
        'related_suppliers' => 1,
    ]);

    $yesterdaySupplierRequest = SupplierRequest::factory()->create([
        'created_at' => Carbon::now()->subDay(),
        'related_suppliers' => 1,
    ]);

    actingAs($user);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(SellerCommunityTable::class)
        ->call('addFilter', Carbon::now()->format('d/m/Y').' - '. Carbon::now()->format('d/m/Y'), 'date_ranges')
        ->assertSet('date_ranges', [Carbon::now()->format('d/m/Y').' - '. Carbon::now()->format('d/m/Y')])
        ->assertSee($todaySupplierRequest->required_product)
        ->assertDontSee($yesterdaySupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = User::factory()->create();
    $segment = Segment::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create([
        'related_suppliers' => 1,
    ]);
    $supplierRequest1->segments()->attach($segment->id);

    $supplierRequest2 = SupplierRequest::factory()->create([
        'related_suppliers' => 1,
    ]);

    actingAs($user);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(SellerCommunityTable::class)
        ->call('addFilter', $supplierRequest1->segments->first()->id, 'segments')
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $user = User::factory()->create();
    $coverage = Coverage::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create([
        'related_suppliers' => 1,
    ]);
    $supplierRequest1->coverages()->attach($coverage->id);

    $supplierRequest2 = SupplierRequest::factory()->create([
        'related_suppliers' => 1,
    ]);

    actingAs($user);

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(SellerCommunityTable::class)
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $user = User::factory()->create();
    $coverage = Coverage::factory()->create();
    $segment = Segment::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);
    $supplierRequest1->coverages()->attach($coverage);
    $supplierRequest1->segments()->attach($segment);

    SupplierRequest::factory()->create([
        'related_suppliers' => true,
    ]);

    actingAs($user);

    // When the clean filters button is clicked, no filter is set
    livewire(SellerCommunityTable::class)
        ->set('date_ranges', [Carbon::now()->subDay()->format('d/m/Y').' - '. Carbon::now()->format('d/m/Y')])
        ->assertSet('date_ranges', [Carbon::now()->subDay()->format('d/m/Y').' - '. Carbon::now()->format('d/m/Y')])
        ->set('segments', [$supplierRequest1->segments->first()->id])
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->set('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->dispatch('clear-filters')
        ->assertSet('date_ranges', [])
        ->assertSet('segments', [])
        ->assertSet('coverages', []);
});
