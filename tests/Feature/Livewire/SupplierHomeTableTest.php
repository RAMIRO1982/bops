<?php

use App\Livewire\SupplierHomeTable;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Keyword;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\Industry;
use Livewire\Livewire;

use function Pest\Livewire\livewire;


it('home page has the SupplierHomeTable component on the page', function () {
    // Given a supplier
    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller'
    ]);

    $supplier = \App\Models\User::factory()->create([
        'need_id' => $needs->id
    ]);

    // When suppliers visit the homepage, they should see the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier)
        ->get('/')
        ->assertSeeLivewire(SupplierHomeTable::class);
});

it('Users companies should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    // When the suppliers visit the home page, they should see the users companies on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Company')
        ->assertSee($supplierRequests[0]->user->company->name)
        ->assertSee($supplierRequests[1]->user->company->name)
        ->assertSee($supplierRequests[2]->user->company->name);
});

it('Supplier requests dates should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    // When the suppliers visit the home page, they should see the supplier requests dates on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Date')
        ->assertSee($supplierRequests[0]->created_at->diffForHumans())
        ->assertSee($supplierRequests[1]->created_at->diffForHumans())
        ->assertSee($supplierRequests[2]->created_at->diffForHumans());
});

it('Supplier requests product/service should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    // When the suppliers visit the home page, they should see the supplier requests product/service on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Product/Service')
        ->assertSee($supplierRequests[0]->required_product)
        ->assertSee($supplierRequests[1]->required_product)
        ->assertSee($supplierRequests[2]->required_product);
});

it('Supplier requests segments should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    $supplierRequests->each(function ($supplierRequest) {
        $supplierRequest->segments()->attach(\App\Models\Segment::factory()->create());
    });

    // When the suppliers visit the home page, they should see the supplier requests segments on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Segment')
        ->assertSee($supplierRequests[0]->segments[0]->name)
        ->assertSee($supplierRequests[1]->segments[0]->name)
        ->assertSee($supplierRequests[2]->segments[0]->name);
});

it('Supplier requests activities should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    $supplierRequests->each(function ($supplierRequest) {
        $supplierRequest->activities()->attach(\App\Models\Activity::factory()->create());
    });

    // When the suppliers visit the home page, they should see the supplier requests activities on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Activity')
        ->assertSee($supplierRequests[0]->activities[0]->description)
        ->assertSee($supplierRequests[1]->activities[0]->description)
        ->assertSee($supplierRequests[2]->activities[0]->description);
});

it('Supplier requests type should appeared on SupplierHomeTable component', function () {
    // Given a supplier and 3 supplier requests
    $supplier = \App\Models\User::factory()->create([
        'need_id' => \App\Models\Need::factory()->create([
            'type' => 'seller'
        ])
    ]);

    $supplierRequests = \App\Models\SupplierRequest::factory()->count(3)->create();

    // When the suppliers visit the home page, they should see the supplier requests type on the SupplierHomeTable component
    \Pest\Laravel\actingAs($supplier);

    Livewire::test(SupplierHomeTable::class)
        ->assertSee('Coverage')
        ->assertSee(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[0]->request_type])
        ->assertSee(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[1]->request_type])
        ->assertSee(\App\Models\SupplierRequest::REQUEST_TYPE[$supplierRequests[2]->request_type]);
});
