<?php

use App\Livewire\RateCompany;
use App\Models\Company;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->company = Company::factory()->create();
    $this->user = User::factory()->buyer()->create();
    actingAs($this->user);
});

test('an user can rate a company', function () {
    // Given we have a company and a user, when the user rates the company
    livewire(RateCompany::class)
        ->dispatch('rate-company', $this->company->id)
        ->set('showModal', true)
        ->assertSet('showModal', true)
        ->set('form.product_service_rating', 0)
        ->assertSet('form.product_service_rating', 0)
        ->set('form.punctuality', 1)
        ->assertSet('form.punctuality', 1)
        ->set('form.communication', 2)
        ->assertSet('form.communication', 2)
        ->set('form.value_for_money', 3)
        ->assertSet('form.value_for_money', 3)
        ->set('form.customer_support', 4)
        ->assertSet('form.customer_support', 4)
        ->set('form.product_service_description', 'Some service')
        ->assertSet('form.product_service_description', 'Some service')
        ->set('form.comments', 'Great company')
        ->assertSet('form.comments', 'Great company')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('notify')
        ->assertSet('showModal', false);

    // Then the company should have a rating
    $this->assertDatabaseHas('reviews', [
        'company_id' => $this->company->id,
        'user_id' => $this->user->id,
        'product_service_rating' => 0,
        'punctuality' => 1,
        'communication' => 2,
        'value_for_money' => 3,
        'customer_support' => 4,
        'product_service_description' => 'Some service',
        'comments' => 'Great company',
    ]);
});

test('product/service description field is required', function () {
    // Given we have a company and a user, when the user rates the company
    livewire(RateCompany::class)
        ->dispatch('rate-company', $this->company->id)
        ->set('showModal', true)
        ->assertSet('showModal', true)
        ->set('form.product_service_rating', 0)
        ->assertSet('form.product_service_rating', 0)
        ->set('form.punctuality', 1)
        ->assertSet('form.punctuality', 1)
        ->set('form.communication', 2)
        ->assertSet('form.communication', 2)
        ->set('form.value_for_money', 3)
        ->assertSet('form.value_for_money', 3)
        ->set('form.customer_support', 4)
        ->assertSet('form.customer_support', 4)
        ->set('form.product_service_description', '')
        ->set('form.comments', 'Great company')
        ->assertSet('form.comments', 'Great company')
        ->call('save')
        ->assertHasErrors('form.product_service_description');
});

test('if a buyer suggested a supplier whose was also his supplier, then he can leave a review if he already did not do so', function () {
    // Given we have a buyer, a supplier request and a company
    livewire(RateCompany::class)
        ->dispatch('rate-suggested-company', $this->company->id)
        ->assertSee(__('Thanks for your recommendation!'))
        ->assertSee(__('Your experience matters: Rate'))
        ->assertSee($this->company->name)
        ->assertSee(__('and help the buying community make informed decisions!'));
});
