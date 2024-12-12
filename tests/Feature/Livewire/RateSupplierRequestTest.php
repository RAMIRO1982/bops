<?php

use App\Models\Company;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->buyer = User::factory()->buyer()->create();
    $this->supplierRequest = SupplierRequest::factory()->recycle($this->buyer)->create(['rated' => false]);
    $this->suggestions = RequestSuggestion::factory(3)->recycle($this->supplierRequest)->create();
    $this->companies = Company::factory(3)->create();

    $this->validData = [
        'user_id' => $this->buyer->id,
        'product_service_rating' => rand(0, 5),
        'punctuality' => rand(0, 5),
        'communication' => rand(0, 5),
        'value_for_money' => rand(0, 5),
        'customer_support' => rand(0, 5),
        'product_service_description' => $this->supplierRequest->required_product,
        'comments' => str_repeat('a', 1000),
    ];
});

it('Only the buyer owner of the supplier request can access this page', function () {

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->assertForbidden();
});

it('A buyer can rate a recommended supplier', function () {

    actingAs($this->buyer);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('recommended_supplier', 1)
        ->assertSet('recommended_supplier', 1)
        ->assertSee(__('Select the supplier you have chosen'))
        ->assertSee(addslashes($this->suggestions[0]->company->name))
        ->assertSee(addslashes($this->suggestions[1]->company->name))
        ->assertSee(addslashes($this->suggestions[2]->company->name))
        ->set('company_id', $this->suggestions->first()->company_id)
        ->assertSet('company_id', $this->suggestions->first()->company_id)
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->assertSet('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->assertSet('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->assertSet('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->assertSet('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->assertSet('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->assertSet('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->assertSet('form.comments', $this->validData['comments'])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('reviews', [
        ...$this->validData,
        'company_id' => $this->suggestions->first()->company_id,
    ]);

    $this->assertDatabaseHas('supplier_requests', [
        'id' => $this->supplierRequest->id,
        'rated' => true,
    ]);
});

it('A buyer can rate a company that does not exit', function () {

    actingAs($this->buyer);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('recommended_supplier', 0)
        ->assertSet('recommended_supplier', 0)
        ->assertSee(__('Help other buyers'))
        ->assertSee(addslashes($this->companies[0]->name))
        ->assertSee(addslashes($this->companies[1]->name))
        ->assertSee(addslashes($this->companies[2]->name))
        ->dispatch('open-company-confirmation-modal', 'new company')
        ->assertSet('company_id', 'new company')
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->assertSet('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->assertSet('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->assertSet('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->assertSet('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->assertSet('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->assertSet('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->assertSet('form.comments', $this->validData['comments'])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('reviews', $this->validData);

    $this->assertDatabaseHas('supplier_requests', [
        'id' => $this->supplierRequest->id,
        'rated' => true,
    ]);

    $this->assertDatabaseHas('companies', [
        'name' => 'new company',
        'suggested' => true,
    ]);
});

it('A buyer can select a company in the system and cancel the selection', function () {

    actingAs($this->buyer);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('recommended_supplier', 0)
        ->assertSet('recommended_supplier', 0)
        ->assertSee(__('Help other buyers'))
        ->assertSee(addslashes($this->companies[0]->name))
        ->assertSee(addslashes($this->companies[1]->name))
        ->assertSee(addslashes($this->companies[2]->name))
        ->dispatch('open-company-confirmation-modal', $this->companies[0]->id)
        ->assertSet('company_id', $this->companies[0]->id)
        ->assertSet('showConfirmationModal', true)
        ->assertSee($this->companies[0]->description)
        ->dispatch('remove-confirm-company')
        ->assertSet('company_id', null)
        ->assertSet('form.company', null);
});

it('A buyer can rate company in the system', function () {

    actingAs($this->buyer);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('recommended_supplier', 0)
        ->dispatch('open-company-confirmation-modal', $this->companies[0]->id)
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->assertSet('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->assertSet('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->assertSet('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->assertSet('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->assertSet('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->assertSet('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->assertSet('form.comments', $this->validData['comments'])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('reviews', [
        ...$this->validData,
        'company_id' => $this->companies[0]->id,
    ]);

    $this->assertDatabaseHas('supplier_requests', [
        'id' => $this->supplierRequest->id,
        'rated' => true,
    ]);
});

it('A buyer can rate a product_service with 0 to 5', function (array $badData, array|string $error) {

    actingAs($this->buyer);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $badData['product_service_rating'])
        ->assertSet('form.product_service_rating', $badData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['product_service_rating' => null], 'form.product_service_rating'],
    [['product_service_rating' => 6], 'form.product_service_rating'],
    [['product_service_rating' => false], 'form.product_service_rating'],
]);

it('A buyer can rate punctuality with 0 to 5', function (array $badData, array|string $error) {
    actingAs($this->buyer);
    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $badData['punctuality'])
        ->assertSet('form.punctuality', $badData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['punctuality' => null], 'form.punctuality'],
    [['punctuality' => 6], 'form.punctuality'],
    [['punctuality' => false], 'form.punctuality'],
]);

it('A buyer can rate communication with 0 to 5', function (array $badData, array|string $error) {
    actingAs($this->buyer);
    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $badData['communication'])
        ->assertSet('form.communication', $badData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['communication' => null], 'form.communication'],
    [['communication' => 6], 'form.communication'],
    [['communication' => false], 'form.communication'],
]);

it('A buyer can rate value_for_money with 0 to 5', function (array $badData, array|string $error) {
    actingAs($this->buyer);
    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $badData['value_for_money'])
        ->assertSet('form.value_for_money', $badData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['value_for_money' => null], 'form.value_for_money'],
    [['value_for_money' => 6], 'form.value_for_money'],
    [['value_for_money' => false], 'form.value_for_money'],
]);

it('A buyer can rate customer_support with 0 to 5', function (array $badData, array|string $error) {
    actingAs($this->buyer);
    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $badData['customer_support'])
        ->assertSet('form.customer_support', $badData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', $this->validData['comments'])
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['customer_support' => null], 'form.customer_support'],
    [['customer_support' => 6], 'form.customer_support'],
    [['customer_support' => false], 'form.customer_support'],
]);

it('A buyer cannot enter a comment longer than 1000', function () {
    actingAs($this->buyer);
    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->set('form.product_service_rating', $this->validData['product_service_rating'])
        ->set('form.punctuality', $this->validData['punctuality'])
        ->set('form.communication', $this->validData['communication'])
        ->set('form.value_for_money', $this->validData['value_for_money'])
        ->set('form.customer_support', $this->validData['customer_support'])
        ->set('form.product_service_description', $this->validData['product_service_description'])
        ->set('form.comments', str_repeat('a', 1001))
        ->assertSet('form.comments', str_repeat('a', 1001))
        ->set('company_id', $this->suggestions->first()->company_id)
        ->call('save')
        ->assertHasErrors('form.comments');
});

test('If the supplier request has rated, the buyer should see the message', function () {
    actingAs($this->buyer);

    $this->supplierRequest->update(['rated' => true]);

    Volt::test('RateSupplierRequest', ['supplierRequest' => $this->supplierRequest])
        ->assertSee(__('Supplier request rated'))
        ->assertSee(__('This supplier request has been successfully rated!'));
});
