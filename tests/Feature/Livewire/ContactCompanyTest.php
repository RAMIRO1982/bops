<?php

use App\Enums\SupplierRequestType;
use App\Livewire\ContactCompany;
use App\Models\Company;
use App\Models\Coverage;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->coverages = Coverage::factory(3)->create();
    $this->seller = User::factory()->seller()->create();

    $this->company = $this->seller->company;
    $this->company->update(['user_id' => $this->seller->id]);

    $this->buyer = User::factory()->buyer()->create();
    actingAs($this->buyer);
});

it('When the show-contact-company is triggered, then the modal is shown', function () {
    // Given a company with a seller as an admin, when the show-contact-company is triggered, then the modal is shown
    livewire(ContactCompany::class, ['coverages' => $this->coverages])
        ->dispatch('show-contact-company', $this->company->id)
        ->assertSet('showModal', true)
        ->assertSee(__('Required products or services'))
        ->assertSee(__('Coverage'))
        ->assertSee(__('Send reply to email'))
        ->assertSee(__('Purchasing type'));
});

it('When the required_product field is empty, and the "Contact" button is clicked, then an error message should be shown',
    function () {
        // Given a company with a seller as an admin and coverages, when the "Contact" button is clicked and the required_product is empty, then an error message should be shown
        livewire(ContactCompany::class, ['coverages' => $this->coverages])
            ->dispatch('show-contact-company', $this->company->id)
            ->set('form.required_product', '')
            ->assertSet('form.required_product', '')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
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
        livewire(ContactCompany::class, ['coverages' => $this->coverages])
            ->dispatch('show-contact-company', $this->company->id)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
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
        // Given a company with a seller as an admin, coverages and a buyer, when the "Contact" button is clicked and the description is empty, then an error message should be shown
        livewire(ContactCompany::class, ['coverages' => $this->coverages])
            ->dispatch('show-contact-company', $this->company->id)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id, $this->coverages[2]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id, $this->coverages[2]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('chat.open', $this->company->user_id));

        $message = $this->buyer->full_name.' | '.$this->buyer->position->name.' | '.$this->buyer->department->name.' | '.$this->buyer->company->name.', ';
        $message .= __('is requiring').' Some product, ';
        $message .= __('in'). ' '. $this->coverages[0]->coverageable->name. ', '. $this->coverages[2]->coverageable->name . ', ';
        $message .= __('is a request for').' '.strtolower(__(SupplierRequestType::getLabelByValue('regular_purchase'))).', ';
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

it('When the company to contact does not have a seller, then the message should be sent to contactoproveedor@bops.com.co',
    function () {
        // Given a company, coverages and a buyer
        $company = Company::factory()->create();
        $contactUser = User::factory()->create(['email' => 'contactoproveedor@bops.com.co']);

        //, when the "Contact" button is clicked and the description is empty, then an error message should be shown
        livewire(ContactCompany::class, ['coverages' => $this->coverages])
            ->dispatch('show-contact-company', $company->id)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id, $this->coverages[2]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id, $this->coverages[2]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('chat.open', $contactUser->id));

        $message = $this->buyer->full_name.' | '.$this->buyer->position->name.' | '.$this->buyer->department->name.' | '.$this->buyer->company->name.', ';
        $message .= __('is requiring').' Some product, ';
        $message .= __('in'). ' '. $this->coverages[0]->coverageable->name. ', '. $this->coverages[2]->coverageable->name . ', ';
        $message .= __('is a request for').' '.strtolower(__(SupplierRequestType::getLabelByValue('regular_purchase'))).', ';
        $message .= __('please contact me by replying to this message'). ' ';
        $message .= __('or by email at'). ' purchase@email.com';
        $message .= ', ' . __('message to supplier') . ' ' . $company->name;

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $this->buyer->id,
            'message' => $message
        ]);

        $this->assertDatabaseHas('company_contacts', [
            'contacting_company_id' => $this->buyer->company_id,
            'contacted_company_id' => $company->id
        ]);
    });
