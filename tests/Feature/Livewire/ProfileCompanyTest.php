<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the user is the company owner, then he should be able to change the company name', function () {
    // Given a user and a company
    $user = \App\Models\User::factory()->create();

    $company = \App\Models\Company::factory()->create([
        'user_id' => $user->id,
    ]);

    $user->company_id = $company->id;

    actingAs($user);

    // Then the user can change the company name
    livewire(\App\Livewire\ProfileCompany::class)
        ->assertDontSee('input disabled');
});


it('When the user is not the company owner, then he should not be able to change the company name', function () {
    // Given a user and a company
    $user = \App\Models\User::factory()->create();

    $company = \App\Models\Company::factory()->create();

    $user->company_id = $company->id;

    actingAs($user);

    // Then the user cannot change the company name
    livewire(\App\Livewire\ProfileCompany::class)
        ->assertSee('input disabled');
});

it('When the user is a buyer, then he should be able to see the purchasing segments', function () {
    // Given a buyer user and a company

    $needs = \App\Models\Need::factory()->create([
        'type' => 'buyer',
    ]);

    $user = \App\Models\User::factory()->create([
        'need_id' => $needs->id,
    ]);

    $company = \App\Models\Company::factory()->create();

    $user->company_id = $company->id;

    actingAs($user);

    // Then the user can see the purchasing segments
    livewire(\App\Livewire\ProfileCompany::class)
        ->assertSee('purchasing_segments');
});


//
//it('When the required_product field is empty, and the "Send request" button is clicked, then an error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', '')
//            ->assertSet('form.required_product', '')
//            ->set('form.coverages', [$coverages[0]->id])
//            ->assertSet('form.coverages', [$coverages[0]->id])
//            ->set('form.purchase_email', 'purchase@email.com')
//            ->assertSet('form.purchase_email', 'purchase@email.com')
//            ->set('form.segment_id', $segment->id)
//            ->assertSet('form.segment_id', $segment->id)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', 'Some description')
//            ->assertSet('form.description', 'Some description')
//            ->call('save')
//            ->assertHasErrors('form.required_product');
//    });
//
//it('When the coverage field is empty, and the "Send request" button is clicked, then an error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', 'Some product')
//            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [])
//            ->assertSet('form.coverages', [])
//            ->set('form.purchase_email', 'purchase@email.com')
//            ->assertSet('form.purchase_email', 'purchase@email.com')
//            ->set('form.segment_id', $segment->id)
//            ->assertSet('form.segment_id', $segment->id)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', 'Some description')
//            ->assertSet('form.description', 'Some description')
//            ->call('save')
//            ->assertHasErrors('form.coverages');
//    });
//
//it('When the purchase_email field is empty, and the "Send request" button is clicked, then an error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', 'Some product')
//            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [$coverages[0]->id])
//            ->assertSet('form.coverages', [$coverages[0]->id])
//            ->set('form.purchase_email', '')
//            ->assertSet('form.purchase_email', '')
//            ->set('form.segment_id', $segment->id)
//            ->assertSet('form.segment_id', $segment->id)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', 'Some description')
//            ->assertSet('form.description', 'Some description')
//            ->call('save')
//            ->assertHasErrors('form.purchase_email');
//    });
//
//it('When the segment field is empty, and the "Send request" button is clicked, then an error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', 'Some product')
//            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [$coverages[0]->id])
//            ->assertSet('form.coverages', [$coverages[0]->id])
//            ->set('form.purchase_email', 'purchase@email.com')
//            ->assertSet('form.purchase_email', 'purchase@email.com')
//            ->set('form.segment_id', null)
//            ->assertSet('form.segment_id', null)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', 'Some description')
//            ->assertSet('form.description', 'Some description')
//            ->call('save')
//            ->assertHasErrors('form.segment_id');
//    });
//
//it('When the description field is empty, and the "Send request" button is clicked, then an error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', 'Some product')
//            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [$coverages[0]->id])
//            ->assertSet('form.coverages', [$coverages[0]->id])
//            ->set('form.purchase_email', 'purchase@email.com')
//            ->assertSet('form.purchase_email', 'purchase@email.com')
//            ->set('form.segment_id', $segment->id)
//            ->assertSet('form.segment_id', $segment->id)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', '')
//            ->assertSet('form.description', '')
//            ->call('save')
//            ->assertHasErrors('form.description');
//    });
//
//it('When the form is fully fill and the "Send request" button is clicked, then no error message should be shown',
//    function () {
//        // Given a user, coverages, and activities
//        $user = \App\Models\User::factory()->create();
//
//        $coverages = \App\Models\Coverage::factory()->count(3)->create();
//        $activities = \App\Models\Activity::factory()->count(3)->create();
//        $segment = \App\Models\Segment::factory()->create();
//
//        // When the "Send request" button is clicked and the form is completed, then an error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\SupplierRequest::class)
//            ->set('showModal', true)
//            ->set('form.required_product', 'Some product')
//            ->assertSet('form.required_product', 'Some product')
//            ->set('form.coverages', [$coverages[0]->id])
//            ->assertSet('form.coverages', [$coverages[0]->id])
//            ->set('form.purchase_email', 'purchase@email.com')
//            ->assertSet('form.purchase_email', 'purchase@email.com')
//            ->set('form.segment_id', $segment->id)
//            ->assertSet('form.segment_id', $segment->id)
//            ->set('form.activities', [$activities[0]->id])
//            ->assertSet('form.activities', [$activities[0]->id])
//            ->set('form.request_type', 'regular_purchase')
//            ->assertSet('form.request_type', 'regular_purchase')
//            ->set('form.description', 'Some description')
//            ->assertSet('form.description', 'Some description')
//            ->call('save')
//            ->assertHasNoErrors()
//            ->assertSet('showModal', false)
//            ->assertDispatched('notify');
//    });
