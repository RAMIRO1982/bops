<?php

use App\Livewire\SupplierRequestSuggestions;
use App\Models\Activity;
use App\Models\Coverage;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->buyer = User::factory()->buyer()->create();
    $this->buyer->position()->associate(\App\Models\Position::factory()->create());
    $this->buyer->department()->associate(\App\Models\Department::factory()->create());

    $this->supplierRequest = SupplierRequest::factory()->create([
        'sos' => 0,
        'user_id' => $this->buyer->id,
    ]);

    $this->supplierRequest->coverages()->attach(Coverage::factory()->create());
    $this->supplierRequest->activities()->attach(Activity::factory()->create());

    $this->suggestion = RequestSuggestion::factory()->recycle($this->supplierRequest)
        ->create(['contact_supplier' => false]);

    User::factory()->seller()->create(['email' => 'contactoproveedor@bops.com.co']);
});

test('see supplier request suggestions', function () {
    // Given a supplier request with coverages and activities, and a suggestion
    // When the user visits the supplier request suggestions page
    actingAs($this->supplierRequest->user);

    // Then the user should see the suggestion details
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSee($this->suggestion->company->name)
        ->assertSee($this->suggestion->email)
        ->assertSee($this->suggestion->phone)
        ->assertSee(__($this->suggestion->known->label()))
        ->assertSee($this->suggestion->website)
        ->assertSee($this->suggestion->description)
        ->assertSee($this->suggestion->user->name)
        ->assertSee($this->suggestion->user->company->name);
});

test('a buyer should see "Send message to suggester" button under the user who recommended if the recommender is a buyer', function () {
    // Given a supplier request and a suggestion, and the suggestion user is a buyer
    $this->suggestion->update(['user_id' => User::factory()->buyer()->create()->id]);

    // When the user visits the supplier request suggestions page
    actingAs($this->supplierRequest->user);

    // Then the user should see the "Send message to suggester" button
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSee(__('Send message to suggester'));
});

test('user should not see "Send message to suggester" button under the user who recommended if he is that user', function () {
    // Given a supplier request and a suggestion, and the suggestion user is the buyer
    $this->suggestion->update(['user_id' => $this->buyer->id]);

    // When the user visits the supplier request suggestions page
    actingAs($this->buyer);

    // Then the user should not see the "Send message to suggester" button
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertDontSee(__('Send message to suggester'));
});

test('a buyer can contact the suggested supplier pressing the button "Contact supplier"', function () {
    // Given a supplier request and a suggestion
    // When the user visits the supplier request suggestions page and press the "Contact supplier" button
    actingAs($this->buyer);
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSee(__('Contact supplier'))
        ->call('contactSupplier', $this->suggestion->id);

    $this->assertEquals($this->suggestion->refresh()->contact_supplier, 1);

    $message = $this->buyer->full_name.' | '.$this->buyer->position->name.' | '.$this->buyer->department->name.' | '.$this->buyer->company->name.', ';
    $message .= __('is requiring').' '.$this->supplierRequest->required_product.', ';
    $message .= __('in').' '.$this->supplierRequest->coverages[0]->coverageable->name.', ';
    $message .= __('is a request for').' '.strtolower(__($this->supplierRequest->request_type->label())).', ';
    $message .= __('please contact me by replying to this message').' ';
    $message .= __('or by email at').' '.$this->supplierRequest->purchase_email;
    $message .= ', '.__('message to supplier').' '.$this->suggestion->company->name;

    $this->assertDatabaseHas('chat_messages', [
        'user_id' => $this->buyer->id,
        'message' => $message,
    ]);

    $this->assertDatabaseHas('company_contacts', [
        'contacting_company_id' => $this->buyer->company_id,
        'contacted_company_id' => $this->suggestion->company_id,
    ]);
});

test('a buyer can contact the recommender pressing the button "Send message to suggester" if the user who suggested is a buyer', function () {
    // Given a supplier request and a suggestion
    // When the user visits the supplier request suggestions page and press the "Send message to suggester" button
    $this->suggestion->update(['user_id' => User::factory()->buyer()->create()->id]);

    actingAs($this->buyer);
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSee(__('Send message to suggester'))
        ->call('contactRecommender', $this->suggestion->id);

    $message = __('Hello, I\'m').' ';
    $message .= $this->buyer->full_name.' | '.$this->buyer->position->name.' | '.$this->buyer->department->name.' | '.$this->buyer->company->name.'. ';
    $message .= __('Thank you for supporting me in my search for suppliers. I would like to consult you..');

    $this->assertDatabaseHas('chat_messages', [
        'user_id' => $this->buyer->id,
        'message' => $message,
    ]);

    $this->assertDatabaseHas('company_contacts', [
        'contacting_company_id' => $this->buyer->company_id,
        'contacted_company_id' => $this->suggestion->refresh()->user->company_id,
    ]);
});

test('if a seller made a supplier suggestion, the user should not see the "Send message to suggester" button', function () {
    // Given a supplier request and a suggestion, and the suggestion user is a seller
    $this->suggestion->update(['user_id' => User::factory()->seller()->create()->id]);
    actingAs($this->supplierRequest->user);

    // When the user visits the supplier request suggestions page
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertDontSee(__('Send message to suggester'));

});

// if there is no suggestion, the user should see a message
test('if there is no suggestion, the user should see a message', function () {
    // Given a supplier request without suggestions
    $this->supplierRequest->suggestions()->delete();

    // When the user visits the supplier request suggestions page
    actingAs($this->supplierRequest->user);

    // Then the user should see the message
    livewire(SupplierRequestSuggestions::class, ['supplierRequest' => $this->supplierRequest])
        ->assertSee(__('There are no suggestions for this request yet'));
});
