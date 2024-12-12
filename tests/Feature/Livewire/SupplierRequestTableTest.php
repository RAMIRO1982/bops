<?php

use App\Livewire\SupplierRequestTable;
use App\Models\Coverage;
use App\Models\RequestSuggestion;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->buyer = User::factory()->buyer()->create();
    $this->supplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();

    actingAs($this->buyer);
});

it('given a the supplier request and the supplier request owner, the supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $otherSupplierRequest = SupplierRequest::factory()->create();

    // the supplier request of the logged user should appear in the livewire component
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee($this->supplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a supplier request id is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $otherSupplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();

    // When a supplier request id is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $this->supplierRequest->id, 'request_numbers')
        ->assertSee($this->supplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $otherSupplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create([
        'created_at' => now()->subMonths(5),
    ]);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', now()->subMonths(4)->format('d/m/Y').' - '.now()->format('d/m/Y'), 'date_ranges')
        ->assertSee($this->supplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $segments = Segment::factory()->count(2)->create();
    $this->supplierRequest->segments()->attach($segments[0]->id);

    $otherSupplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();
    $otherSupplierRequest->segments()->attach($segments[1]->id);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $segments[0]->id, 'segments')
        ->assertSee($segments[0]->name)
        ->assertDontSee($segments[1]->name);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $coverage = Coverage::factory()->create();
    $this->supplierRequest->coverages()->attach($coverage);

    $otherSupplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSee($this->supplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('when a supplier request required_product is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $otherSupplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();

    // When a required_product is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->call('addFilter', $this->supplierRequest->required_product, 'required_products')
        ->assertSee($this->supplierRequest->required_product)
        ->assertDontSee($otherSupplierRequest->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $coverage = Coverage::factory()->create();
    $this->supplierRequest->coverages()->attach($coverage);

    // When a required_product is searched, the correct supplier request should appear on the table list
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->set('request_numbers', [$this->supplierRequest->id])
        ->set('date_ranges', [now()->subDay()->format('d/m/Y').' - '.now()->format('d/m/Y')])
        ->set('segments', [$this->supplierRequest->segment_id])
        ->set('coverages', [$this->supplierRequest->coverages->first()->id])
        ->set('required_products', [$this->supplierRequest->required_product])
        ->assertSet('request_numbers', [$this->supplierRequest->id])
        ->assertSet('date_ranges', [now()->subDay()->format('d/m/Y').' - '.now()->format('d/m/Y')])
        ->assertSet('segments', [$this->supplierRequest->segment_id])
        ->assertSet('coverages', [$this->supplierRequest->coverages->first()->id])
        ->assertSet('required_products', [$this->supplierRequest->required_product])
        ->dispatch('clear-filters')
        ->assertSet('request_numbers', [])
        ->assertSet('date_ranges', [])
        ->assertSet('segments', [])
        ->assertSet('coverages', [])
        ->assertSet('required_products', []);
});

it('if a supplier request is active, should appeared the state and the remaining time ', function () {
    // Given a buyer with a supplier request
    $this->supplierRequest->update(['state' => 'active']);

    // Then the state and the remaining time should appear on the supplier request table
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee(__(Str::ucfirst(__($this->supplierRequest->state))));
});

it('if a supplier request is finished, should appeared the state and the closed time ', function () {
    // Given a buyer with a supplier request
    $this->supplierRequest->update([
        'state' => 'finished',
        'closed_at' => now(),
    ]);

    // Then the state and the remaining time should appear on the supplier request table
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee(__(Str::ucfirst(__($this->supplierRequest->state))))
        ->assertSee($this->supplierRequest->closed_at->format('d/m/Y H:i'));
});

it('a buyer cannot reactivate or edit finished supplier request', function () {
    // Given a buyer with a finished supplier request
    $this->supplierRequest->update([
        'state' => 'finished',
        'closed_at' => now(),
    ]);

    // Then the buyer should not see the reactivation button
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertDontSee(__('Closing date'));
});

it('When a supplier request is closed, the buyer should see the rating button', function () {
    // Given a buyer with a finished supplier request
    $this->supplierRequest->update([
        'state' => 'finished',
        'closed_at' => now(),
        'rated' => false,
    ]);

    RequestSuggestion::factory()->recycle($this->supplierRequest)->create();

    // Then the buyer should see the rating button
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertSee(__('Rate supplier'));
});

it('When a supplier request is closed and rated, the buyer should not see the rating button', function () {
    // Given a buyer with a finished supplier request
    $this->supplierRequest->update([
        'state' => 'finished',
        'closed_at' => now(),
        'rated' => true,
    ]);

    // Then the buyer should see the rating button
    livewire(SupplierRequestTable::class, ['arrayCoverages' => $this->coverages, 'arraySegments' => $this->segments])
        ->assertDontSee(__('Rate supplier'));
});
