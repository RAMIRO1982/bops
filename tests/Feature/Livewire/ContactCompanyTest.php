<?php

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->seller = \App\Models\User::factory()->seller()->create();

    $this->company = $this->seller->company;
    $this->company->update(['user_id' => $this->seller->id]);

    $this->buyer = \App\Models\User::factory()->buyer()->create();
    actingAs($this->buyer);
});

it('When the show-contact-company is triggered, then the modal is shown', function () {
    // Given a company with a seller as an admin, when the show-contact-company is triggered, then the modal is shown
    livewire(\App\Livewire\ContactCompany::class, ['company' => $this->company])
        ->dispatch('show-contact-company')
        ->assertSet('showModal', true)
        ->assertSee(__('Required products or services'))
        ->assertSee(__('Coverage'))
        ->assertSee(__('Send reply to email'))
        ->assertSee(__('Purchasing type'));
});

it('When the "Cancel" button is clicked, then the modal is hidden', function () {
    // Given a company with a seller as an admin, when the "Cancel" button is clicked, then the form is hidden
    livewire(\App\Livewire\ContactCompany::class, ['company' => $this->company])
        ->dispatch('show-contact-company')
        ->dispatch('hide-contact-company')
        ->assertSet('showModal', false);
});

it('When the required_product field is empty, and the "Contact" button is clicked, then an error message should be shown',
    function () {
        // Given a company with a seller as an admin and coverages
        $coverages = \App\Models\Coverage::factory(3)->create();

        // When the "Contact" button is clicked and the required_product is empty, then an error message should be shown
        livewire(\App\Livewire\ContactCompany::class, ['company' => $this->company])
            ->dispatch('show-contact-company')
            ->set('form.required_product', '')
            ->assertSet('form.required_product', '')
            ->set('form.coverages', [$coverages[0]->id])
            ->assertSet('form.coverages', [$coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->call('save')
            ->assertHasErrors('form.required_product');
    });

it('When the coverage field is empty, and the "Contact" button is clicked, then an error message should be shown',
    function () {
        // Given a company with a seller as an admin, when the "Contact" button is clicked and the coverage is empty, then an error message should be shown
        livewire(\App\Livewire\ContactCompany::class, ['company' => $this->company])
            ->dispatch('show-contact-company')
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [])
            ->assertSet('form.coverages', [])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->call('save')
            ->assertHasErrors('form.coverages');
    });

it('When the form is fully fill and the "Contact" button is clicked, then no error message should be shown',
    function () {

        // Given a company with a seller as an admin, coverages and a buyer
        $coverages = \App\Models\Coverage::factory(3)->create();

        // When the "Contact" button is clicked and the description is empty, then an error message should be shown
        livewire(\App\Livewire\ContactCompany::class, ['company' => $this->company])
            ->dispatch('show-contact-company')
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$coverages[0]->id, $coverages[2]->id])
            ->assertSet('form.coverages', [$coverages[0]->id, $coverages[2]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('chat.open', $this->company->user_id));

        $message = $this->buyer->name.' | '.$this->buyer->position->name.' | '.$this->buyer->department->name.' | '.$this->buyer->company->name.', ';
        $message .= __('is requiring').' Some product, ';
        $message .= __('in'). ' '. $coverages[0]->coverageable->name. ', '. $coverages[2]->coverageable->name . ', ';
        $message .= __('is a request for').' '.strtolower(__(\App\Models\SupplierRequest::REQUEST_TYPE['regular_purchase'])).', ';
        $message .= __('please contact me by replying to this message'). ' ';
        $message .= __('or by email at'). ' purchase@email.com';

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $this->buyer->id,
            'message' => $message
        ]);

        $this->assertDatabaseHas('company_contacts', [
            'contacting_company_id' => $this->buyer->company_id,
            'contacted_company_id' => $this->company->id
        ]);
    });
