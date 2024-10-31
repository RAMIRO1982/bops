<?php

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
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('When the required_product field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', '')
            ->assertSet('form.required_product', '')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [$this->segments[0]->id])
            ->assertSet('form.segments', [$this->segments[0]->id])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', 'Some description')
            ->assertSet('form.description', 'Some description')
            ->call('save')
            ->assertHasErrors('form.required_product');
    });

it('When the coverage field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [])
            ->assertSet('form.coverages', [])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [$this->segments[0]->id])
            ->assertSet('form.segments', [$this->segments[0]->id])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', 'Some description')
            ->assertSet('form.description', 'Some description')
            ->call('save')
            ->assertHasErrors('form.coverages');
    });

it('When the segments field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [])
            ->assertSet('form.segments', [])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', 'Some description')
            ->assertSet('form.description', 'Some description')
            ->call('save')
            ->assertHasErrors('form.segments');
    });

it('When the description field is empty, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [$this->segments[0]->id])
            ->assertSet('form.segments', [$this->segments[0]->id])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', '')
            ->assertSet('form.description', '')
            ->call('save')
            ->assertHasErrors('form.description');
    });

it('When the description field is longer then 1000 character, and the "Send request" button is clicked, then an error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [$this->segments[0]->id])
            ->assertSet('form.segments', [$this->segments[0]->id])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->call('save')
            ->assertHasErrors('form.description');
    });

it('When the form is fully fill and the "Send request" button is clicked, then no error message should be shown',
    function () {
        // Given a user, coverages, and activities, when the "Send request" button is clicked and the form is completed, then an error message should be shown
        livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->set('showModal', true)
            ->set('form.required_product', 'Some product')
            ->assertSet('form.required_product', 'Some product')
            ->set('form.coverages', [$this->coverages[0]->id])
            ->assertSet('form.coverages', [$this->coverages[0]->id])
            ->set('form.purchase_email', 'purchase@email.com')
            ->assertSet('form.purchase_email', 'purchase@email.com')
            ->set('form.segments', [$this->segments[0]->id])
            ->assertSet('form.segments', [$this->segments[0]->id])
            ->set('form.activities', [$this->activities[0]->id])
            ->assertSet('form.activities', [$this->activities[0]->id])
            ->set('form.request_type', 'regular_purchase')
            ->assertSet('form.request_type', 'regular_purchase')
            ->set('form.description', 'Some description')
            ->assertSet('form.description', 'Some description')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('successMessage', true)
            ->assertSee(__('Your request has been successfully published!'))
            ->assertSee(__('You will be receiving recommendations from the community over the course of the next 6 hours.'))
            ->assertSee(__('Close'));
    });

it('the buyer can set up the closed_at datetime', function () {
    // Given a user, coverages, and activities, when the "Send request" button is clicked, then the closed_at datetime should appeared
    livewire(CreateSupplierRequest::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->set('showModal', true)
        ->set('form.required_product', 'Some product')
        ->set('form.coverages', [$this->coverages[0]->id])
        ->set('form.purchase_email', 'purchase@email.com')
        ->set('form.segments', [$this->segments[0]->id])
        ->set('form.activities', [$this->activities[0]->id])
        ->set('form.request_type', 'regular_purchase')
        ->set('form.description', 'Some description')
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
