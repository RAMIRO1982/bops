<?php

use App\Livewire\CompanyRegistration5;
use App\Models\Certification;
use App\Models\Company;
use App\Models\Payment;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->company = Company::factory()->create();
});

it('When the "Next" button is clicked and the form is completed, then the form 7 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $user = User::factory()->recycle($this->company)->create();
    $certifications = Certification::factory(2)->create();
    $payments = Payment::factory(2)->create();

    // When the "Next" button is clicked and the form is completed, then the form 7 should be shown
    actingAs($user);

    livewire(CompanyRegistration5::class)
        ->set('form5.certifications', [$certifications[0]->id])
        ->assertSet('form5.certifications', [$certifications[0]->id])
        ->set('form5.sales', 1000000)
        ->assertSet('form5.sales', 1000000)
        ->set('form5.employees', 100)
        ->assertSet('form5.employees', 100)
        ->set('form5.buyerPaymentTerms', [$payments[0]->id])
        ->assertSet('form5.buyerPaymentTerms', [$payments[0]->id])
        ->set('form5.sellerPaymentTerms', [$payments[1]->id])
        ->assertSet('form5.sellerPaymentTerms', [$payments[1]->id])
        ->set('form5.public', false)
        ->assertSet('form5.public', false)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $this->company->id,
        'sales' => 1000000,
        'employees' => 100,
        'public' => false,
    ]);

    $this->assertDatabaseHas('certification_company', [
        'company_id' => $this->company->id,
        'certification_id' => $certifications[0]->id,
    ]);

    $this->assertDatabaseHas('company_buyer_payment', [
        'company_id' => $this->company->id,
        'payment_id' => $payments[0]->id,
    ]);

    $this->assertDatabaseHas('company_seller_payment', [
        'company_id' => $this->company->id,
        'payment_id' => $payments[1]->id,
    ]);
});

it('When the certifications field is empty, the user is a seller, and the "Next" button is clicked, then an error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $user = User::factory()
            ->seller()
            ->for($this->company)
            ->create();

        $payments = Payment::factory(2)->create();

        // When the "Next" button is clicked and the form is completed, then an error message should be shown
        actingAs($user);

        livewire(CompanyRegistration5::class)
            ->set('form5.sales', 1000000)
            ->assertSet('form5.sales', 1000000)
            ->set('form5.employees', 100)
            ->assertSet('form5.employees', 100)
            ->set('form5.buyer_payment_terms', [$payments[0]->id])
            ->assertSet('form5.buyer_payment_terms', [$payments[0]->id])
            ->set('form5.seller_payment_terms', [$payments[1]->id])
            ->assertSet('form5.seller_payment_terms', [$payments[1]->id])
            ->set('form5.public', false)
            ->assertSet('form5.public', false)
            ->call('save')
            ->assertHasErrors('form5.certifications');
    });

it('if it is a reminder, reminder text should be shown', function () {
    // Given a user and an incomplete company
    $user = User::factory()
        ->seller()
        ->for($this->company)
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(CompanyRegistration5::class)
        ->set('reminder', true)
        ->assertSee(__('Increase your sales opportunities!'))
        ->assertSee(__('A little more information will allow you to stand out and be contacted easily.'));
});
