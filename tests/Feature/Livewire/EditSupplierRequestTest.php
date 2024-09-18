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
    $this->user = User::factory()->create();
    actingAs($this->user);

    $this->supplierRequest = SupplierRequest::factory()
        ->recycle($this->user)
        ->create();

    $this->supplierRequest->coverages()->attach($this->coverages);
    $this->supplierRequest->segments()->attach($this->segments);
    $this->supplierRequest->activities()->attach($this->activities);
});

it('When the a user trigger edit-supplier-request event, then the modal should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->assertSet('showModal', true)
            ->assertSet('form.required_product', $this->supplierRequest->required_product)
            ->assertSet('form.coverages', [$this->coverages[0]->id, $this->coverages[1]->id, $this->coverages[2]->id])
            ->assertSet('form.purchase_email', $this->supplierRequest->purchase_email)
            ->assertSet('form.segments', [$this->segments[0]->id, $this->segments[1]->id, $this->segments[2]->id])
            ->assertSet('form.activities', [$this->activities[0]->id, $this->activities[1]->id, $this->activities[2]->id])
            ->assertSet('form.request_type', $this->supplierRequest->request_type)
            ->assertSet('form.description', $this->supplierRequest->description);
    });

it('When the required_product field is empty, and the "Update request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->set('form.required_product', '')
            ->assertSet('form.required_product', '')
            ->call('save')
            ->assertHasErrors('form.required_product');
    });

it('When the coverage field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->set('form.coverages', [])
            ->assertSet('form.coverages', [])
            ->call('save')
            ->assertHasErrors('form.coverages');
    });

it('When the segments field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->set('form.segments', [])
            ->assertSet('form.segments', [])
            ->call('save')
            ->assertHasErrors('form.segments');
    });

it('When the description field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->set('form.description', '')
            ->assertSet('form.description', '')
            ->call('save')
            ->assertHasErrors('form.description');
    });

it('When the description field is longer then 1000 character, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->set('form.description', str_repeat('a', 1001))
            ->assertSet('form.description', str_repeat('a', 1001))
            ->call('save')
            ->assertHasErrors('form.description');
    });

it('When the form is fully fill and the "Send request" button is clicked, then no error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        $this->supplierRequest->update(['network_buyers' => true]);
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('showEditSupplierRequestModal', $this->supplierRequest->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('update-supplier-request-table')
            ->assertDispatched('notify')
            ->assertSet('showModal', false);
    });

it('A user can change the state of a Supplier Request',
    function () {
        // Given a user, coverages, and activities, when the user click the "Finish" button, then the state of the supplier request should be changed to inactive
        $firstState = $this->supplierRequest->state;

        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('changeStateSupplierRequest', $this->supplierRequest->id);

        $this->assertDatabaseHas('supplier_requests', [
            'id' => $this->supplierRequest->id,
            'state' => $firstState == 'active' ? 'finished' : 'active'
        ]);

        // Given a user, coverages, and activities, when the user click the "Active" button, then the state of the supplier request should be changed to active
        livewire(EditSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->call('changeStateSupplierRequest', $this->supplierRequest->id);

        $this->assertDatabaseHas('supplier_requests', [
            'id' => $this->supplierRequest->id,
            'state' => $firstState
        ]);
    });
