<?php

test('an user can rate a company', function () {
    // Given we have a company and a user
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When the user rates the company
    \Pest\Livewire\livewire(\App\Livewire\RateCompany::class)
        ->dispatch('rate-company', $company->id)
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
        'company_id' => $company->id,
        'user_id' => $user->id,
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
    // Given we have a company and a user
    $company = \App\Models\Company::factory()->create();
    $user = \App\Models\User::factory()->create();

    \Pest\Laravel\actingAs($user);

    // When the user rates the company
    \Pest\Livewire\livewire(\App\Livewire\RateCompany::class)
        ->dispatch('rate-company', $company->id)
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
