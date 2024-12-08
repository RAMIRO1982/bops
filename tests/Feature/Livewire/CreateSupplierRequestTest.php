<?php

use App\Enums\SupplierRequestType;
use App\Livewire\CreateSupplierRequest;
use App\Models\Activity;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->activities = Activity::factory(3)->create();
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
    $this->buyer = User::factory()->buyer()->create();

    $supplierRequestTypeValues = SupplierRequestType::cases();
    $randomSupplierRequestType = $supplierRequestTypeValues[array_rand($supplierRequestTypeValues)];

    $this->validData = [
        'required_product' => str_repeat('a', 255),
        'purchase_email' => 'purchase@email.com',
        'coverages' => [$this->coverages[0]->id, $this->coverages[1]->id, $this->coverages[2]->id],
        'segments' => [$this->segments[0]->id, $this->segments[1]->id, $this->segments[2]->id],
        'activities' => [$this->activities[0]->id, $this->activities[1]->id, $this->activities[2]->id],
        'request_type' => $randomSupplierRequestType->value,
        'description' => str_repeat('a', 999),
    ];
});

it('A guest cannot create a supplier request', function () {
    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertForbidden();
});

it('A seller cannot create a supplier request', function () {
    actingAs(User::factory()->seller()->create());

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertForbidden();
});

it('Required valid required_product', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $badData['required_product'])
        ->assertSet('form.required_product', $badData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['required_product' => null], 'form.required_product'],
    [['required_product' => ''], 'form.required_product'],
    [['required_product' => str_repeat('a', 256)], 'form.required_product'],
]);

it('Required valid coverage', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $badData['coverages'])
        ->assertSet('form.coverages', $badData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['coverages' => []], 'form.coverages'],
    [['coverages' => [4, 5, 6]], 'form.coverages'],
]);

it('Required valid purchase_email', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $badData['purchase_email'])
        ->assertSet('form.purchase_email', $badData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['purchase_email' => 'invalid-email'], 'form.purchase_email'],
]);

it('Required valid segments', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    Segment::factory()->create();

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $badData['segments'])
        ->assertSet('form.segments', $badData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['segments' => []], 'form.segments'],
    [['segments' => [5, 6, 7]], 'form.segments'],
    [['segments' => [1, 2, 3, 4]], 'form.segments'],
]);

it('Required valid activities', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    Activity::factory()->create();

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $badData['activities'])
        ->assertSet('form.activities', $badData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['activities' => [4, 5, 6]], 'form.activities'],
]);

it('Required valid description', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $badData['description'])
        ->assertSet('form.description', $badData['description'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['description' => null], 'form.description'],
    [['description' => ''], 'form.description'],
    [['description' => str_repeat('a', 1001)], 'form.description'],
]);

it('Required valid network_buyers and related_suppliers', function (array $badData, array|string $error) {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->set('form.network_buyers', $badData['network_buyers'])
        ->assertSet('form.network_buyers', $badData['network_buyers'])
        ->set('form.related_suppliers', $badData['related_suppliers'])
        ->assertSet('form.related_suppliers', $badData['related_suppliers'])
        ->call('save')
        ->assertHasErrors($error);
})->with([
    [['network_buyers' => false, 'related_suppliers' => false], ['form.network_buyers', 'form.related_suppliers']],
    [['network_buyers' => 0, 'related_suppliers' => 0], ['form.network_buyers', 'form.related_suppliers']],
    [['network_buyers' => null, 'related_suppliers' => null], ['form.network_buyers', 'form.related_suppliers']],
    [['network_buyers' => '', 'related_suppliers' => ''], ['form.network_buyers', 'form.related_suppliers']],
    [['network_buyers' => 'invalid', 'related_suppliers' => 'invalid'], ['form.network_buyers', 'form.related_suppliers']],
    [['network_buyers' => 'a', 'related_suppliers' => 'b'], ['form.network_buyers', 'form.related_suppliers']],
]);

it('When the form is fully fill and the "Send request" button is clicked, then no error message should be shown',
    function () {
        actingAs($this->buyer);

        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', $this->validData['required_product'])
            ->assertSet('form.required_product', $this->validData['required_product'])
            ->set('form.coverages', $this->validData['coverages'])
            ->assertSet('form.coverages', $this->validData['coverages'])
            ->set('form.purchase_email', $this->validData['purchase_email'])
            ->assertSet('form.purchase_email', $this->validData['purchase_email'])
            ->set('form.segments', $this->validData['segments'])
            ->assertSet('form.segments', $this->validData['segments'])
            ->set('form.activities', $this->validData['activities'])
            ->assertSet('form.activities', $this->validData['activities'])
            ->set('form.request_type', $this->validData['request_type'])
            ->assertSet('form.request_type', $this->validData['request_type'])
            ->set('form.description', $this->validData['description'])
            ->assertSet('form.description', $this->validData['description'])
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('successMessage', true)
            ->assertSee(__('Your request has been successfully published!'))
            ->assertSee(__('You will be receiving recommendations from the community over the course of the next 6 hours.'))
            ->assertSee(__('Close'));

        $this->assertDatabaseHas('supplier_requests', [
            'required_product' => $this->validData['required_product'],
            'purchase_email' => $this->validData['purchase_email'],
            'description' => $this->validData['description'],
            'request_type' => $this->validData['request_type'],
            'user_id' => $this->buyer->id,
        ]);

        $this->assertDatabaseCount('coverage_supplier_request', 3);
        $this->assertDatabaseCount('segment_supplier_request', 3);
        $this->assertDatabaseCount('activity_supplier_request', 3);
    });

it('the buyer can set up the closed_at datetime', function () {
    actingAs($this->buyer);

    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', $this->validData['required_product'])
        ->assertSet('form.required_product', $this->validData['required_product'])
        ->set('form.coverages', $this->validData['coverages'])
        ->assertSet('form.coverages', $this->validData['coverages'])
        ->set('form.purchase_email', $this->validData['purchase_email'])
        ->assertSet('form.purchase_email', $this->validData['purchase_email'])
        ->set('form.segments', $this->validData['segments'])
        ->assertSet('form.segments', $this->validData['segments'])
        ->set('form.activities', $this->validData['activities'])
        ->assertSet('form.activities', $this->validData['activities'])
        ->set('form.request_type', $this->validData['request_type'])
        ->assertSet('form.request_type', $this->validData['request_type'])
        ->set('form.description', $this->validData['description'])
        ->assertSet('form.description', $this->validData['description'])
        ->call('save')
        ->assertSee(__('Schedule closing of responses'))
        ->dispatch('update-closed-at', closedAt: '')
        ->assertHasErrors('closedAt')
        ->dispatch('update-closed-at', closedAt: '01/06/1982 12:00')
        ->assertSet('closedAt', '01/06/1982 12:00');

    // Then the closed_at datetime should be saved
    $this->assertDatabaseHas('supplier_requests', [
        'closed_at' => \Carbon\Carbon::createFromFormat('d/m/Y H:i', '01/06/1982 12:00'),
    ]);
});
