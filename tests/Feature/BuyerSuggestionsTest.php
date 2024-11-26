<?php

use App\Models\Activity;
use App\Models\Coverage;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    $this->buyer = User::factory()->buyer()->create();
    $this->supplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create();
    $this->supplierRequest->coverages()->attach(Coverage::factory()->create());
    $this->supplierRequest->activities()->attach(Activity::factory()->create());

});

test('only a owner of the supplier can access their own suggestions', function () {
    $anotherBuyer = User::factory()->buyer()->create();
    actingAs($anotherBuyer);

    get(route('supplier-requests.show', $this->supplierRequest))->assertStatus(403);
});

test('the buyer can access to their own supplier suggestions', function () {
    actingAs($this->buyer);

    get(route('supplier-requests.show', $this->supplierRequest))
        ->assertStatus(200)
        ->assertSee(__('Supplier information'))
        ->assertSee(__('Back to your requests'));
});

it('when the user clicked a suggestion in the notification modal, should appeared the current modal with the suggestion', function () {
    $suggestion = RequestSuggestion::factory()->recycle($this->supplierRequest)->create();

    // When the user clicked the suggestion in the notification modal, the current modal should appear with the suggestion
    actingAs($this->buyer);
    get(route('supplier-requests.show', $this->supplierRequest).'?request_suggestion_id='.$suggestion->id)
        ->assertSee($suggestion->description);
});

test('see supplier request details', function () {
    // Given a supplier request with coverages and activities
    // When the user visits the supplier request suggestions page
    actingAs($this->supplierRequest->user);

    // Then the user should see the supplier request details
    get(route('supplier-requests.show', $this->supplierRequest))
        ->assertSee(__('Request Details'))
        ->assertSee($this->supplierRequest->required_product)
        ->assertSee($this->supplierRequest->coverages->first()->coverageable->name)
        ->assertSee($this->supplierRequest->purchase_email)
        ->assertSee($this->supplierRequest->activities()->first()->description)
        ->assertSee(__($this->supplierRequest->request_type->label()))
        ->assertSee($this->supplierRequest->description);
});

