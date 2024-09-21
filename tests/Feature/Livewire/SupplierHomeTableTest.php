<?php

use App\Livewire\SupplierHomeTable;
use Livewire\Livewire;

use function Pest\Livewire\livewire;


it('home page has the SupplierHomeTable component on the page', function () {
    // Given a supplier
    $supplier = \App\Models\User::factory()->seller()->create();

    // When suppliers visit the homepage, they should see the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier)
        ->get(route('dashboard'))
        ->assertSeeLivewire(SupplierHomeTable::class);
});

it('Users companies should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    // When the suppliers visit the home page, they should see the users companies on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('Company'))
        ->assertSee($supplierRequests[0]->user->company->name)
        ->assertSee($supplierRequests[1]->user->company->name)
        ->assertSee($supplierRequests[2]->user->company->name);
});

it('Supplier requests dates should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    // When the suppliers visit the home page, they should see the supplier requests dates on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('State'))
        ->assertSee($supplierRequests[0]->state == 'active' ? $supplierRequests[0]->closed_at->diffForHumans() : $supplierRequests[0]->closed_at->format('d/m/Y H:i'))
        ->assertSee($supplierRequests[1]->state == 'active' ? $supplierRequests[1]->closed_at->diffForHumans() : $supplierRequests[1]->closed_at->format('d/m/Y H:i'))
        ->assertSee($supplierRequests[2]->state == 'active' ? $supplierRequests[2]->closed_at->diffForHumans() : $supplierRequests[2]->closed_at->format('d/m/Y H:i'));
});

it('Supplier requests product/service should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    // When the suppliers visit the home page, they should see the supplier requests product/service on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('Product/Service'))
        ->assertSee($supplierRequests[0]->required_product)
        ->assertSee($supplierRequests[1]->required_product)
        ->assertSee($supplierRequests[2]->required_product);
});

it('Supplier requests segments should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    $supplierRequests->each(function ($supplierRequest) {
        $supplierRequest->segments()->attach(\App\Models\Segment::factory()->create());
    });

    // When the suppliers visit the home page, they should see the supplier requests segments on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('Segment'))
        ->assertSee($supplierRequests[0]->segments[0]->name)
        ->assertSee($supplierRequests[1]->segments[0]->name)
        ->assertSee($supplierRequests[2]->segments[0]->name);
});

it('Supplier requests activities should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    $supplierRequests->each(function ($supplierRequest) {
        $supplierRequest->activities()->attach(\App\Models\Activity::factory()->create());
    });

    // When the suppliers visit the home page, they should see the supplier requests activities on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('Activity'))
        ->assertSee($supplierRequests[0]->activities[0]->description)
        ->assertSee($supplierRequests[1]->activities[0]->description)
        ->assertSee($supplierRequests[2]->activities[0]->description);
});

it('Supplier requests type should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->seller()->create();

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create([
        'related_suppliers' => true,
    ]);

    // When the suppliers visit the home page, they should see the supplier requests type on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee(__('Coverage'))
        ->assertSee(__(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[0]->request_type]))
        ->assertSee(__(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[1]->request_type]))
        ->assertSee(__(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[2]->request_type]));
});

it('sellers cannot apply to finished supplier requests', function () {
    // Given a seller and a supplier request
    $supplierRequest = \App\Models\SupplierRequest::factory()->finished()->create([
        'related_suppliers' => true,
    ]);

    $user = \App\Models\User::factory()->seller()->create();

    \Pest\Laravel\actingAs($user);

    // Then the buyer cannot enter recommendations
    livewire(\App\Livewire\SupplierHomeTable::class)
        ->assertDontSee(__('Request details'));

});
