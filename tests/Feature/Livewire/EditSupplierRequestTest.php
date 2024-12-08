<?php

use App\Livewire\EditSupplierRequest;
use App\Models\Activity;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->activities = Activity::factory(3)->create();
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->buyer = User::factory()->buyer()->create();

    $this->supplierRequest = SupplierRequest::factory()
        ->recycle($this->buyer)
        ->active()
        ->create();

    $this->supplierRequest->coverages()->attach($this->coverages);
    $this->supplierRequest->segments()->attach($this->segments);
    $this->supplierRequest->activities()->attach($this->activities);
});

it('only the owner of the supplier request can edit it', function () {
    // Given a user, coverages, and activities, when the user is not the owner of the supplier request, then the user should not be able to edit it
    livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
        ->assertForbidden();

    actingAs(User::factory()->seller()->create());

    livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
        ->assertForbidden();
});

it('When the a user trigger edit-supplier-request event, then the modal should be shown', function () {
    // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
    actingAs($this->buyer);

    livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
        ->assertSet('showModal', true)
        ->assertSet('form.required_product', $this->supplierRequest->required_product)
        ->assertSet('form.coverages', [$this->coverages[0]->id, $this->coverages[1]->id, $this->coverages[2]->id])
        ->assertSet('form.purchase_email', $this->supplierRequest->purchase_email)
        ->assertSet('form.segments', [$this->segments[0]->id, $this->segments[1]->id, $this->segments[2]->id])
        ->assertSet('form.activities', [$this->activities[0]->id, $this->activities[1]->id, $this->activities[2]->id])
        ->assertSet('form.request_type', $this->supplierRequest->request_type)
        ->assertSet('form.description', $this->supplierRequest->description)
        ->assertSet('form.network_buyers', $this->supplierRequest->network_buyers)
        ->assertSet('form.related_suppliers', $this->supplierRequest->related_suppliers);
});

it('When the form is fully fill and the "Send request" button is clicked, then the supplier requests table should be updated', function () {
    // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
    actingAs($this->buyer);

    $this->supplierRequest->update(['network_buyers' => true]);
    livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('update-supplier-request-table')
        ->assertSet('showModal', false);
});

it('A user can change the state of a Supplier Request', function () {
    // Given a user, coverages, and activities, when the user click the "Finish" button, then the state of the supplier request should be changed to inactive
    actingAs($this->buyer);

    livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->call('finishSupplierRequest', $this->supplierRequest->id);

    $this->assertDatabaseHas('supplier_requests', [
        'id' => $this->supplierRequest->id,
        'state' => 'finished',
    ]);
});
