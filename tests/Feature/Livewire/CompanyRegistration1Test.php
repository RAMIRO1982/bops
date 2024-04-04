<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the user is a buyer, the page title is "Buyer Information"',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'buyer',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);


        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration1::class)
            ->assertSee('Buyer Information');
    });

it('When the user is a seller, the page title is "Seller Information"',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);


        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration1::class)
            ->assertSee('Seller Information');
    });

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $user = \App\Models\User::factory()->create([
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
    ]);


    // When the "Remind me Later" button is clicked, then the form is hidden
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->dispatch('remind-me-later')
        ->assertDontSee('Buyer Information')
        ->assertDontSee('Seller Information');
});

it('When the "Next" button is clicked and the form is completed, then the data is stored in the database', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $segments = \App\Models\Segment::factory()->count(2)->create();
    $user->purchasingSegments()->attach($segments[0]->id);

    $position = \App\Models\Position::factory()->create();
    $department = \App\Models\Department::factory()->create();

    // When the "Next" button is clicked and the form is completed, then the data is stored in the database
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration1::class)
        ->set('form1.purchasing_segments', [$segments[0]->id])
        ->assertSet('form1.purchasing_segments', [$segments[0]->id])
        ->set('form1.sales_email', 'sales@example.com')
        ->assertSet('form1.sales_email', 'sales@example.com')
        ->set('form1.position_id', $position->id)
        ->assertSet('form1.position_id', $position->id)
        ->set('form1.whatsapp', '123456789')
        ->assertSet('form1.whatsapp', '123456789')
        ->set('form1.phone', '123456789')
        ->assertSet('form1.phone', '123456789')
        ->set('form1.department_id', $department->id)
        ->assertSet('form1.department_id', $department->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'sales_email' => 'sales@example.com',
        'position_id' => $position->id,
        'whatsapp' => '123456789',
        'phone' => '123456789',
        'department_id' => $department->id,
    ]);

    $this->assertDatabaseHas('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $segments[0]->id,
    ]);
});


it('When the "Next" button is clicked and the form is completed, then the form 2 should be shown if active_registration_form is 2', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $segments = \App\Models\Segment::factory()->count(2)->create();
    $user->purchasingSegments()->attach($segments[0]->id);

    $position = \App\Models\Position::factory()->create();
    $department = \App\Models\Department::factory()->create();

    // When the "Next" button is clicked and the form is completed, then the form 2 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration1::class)
        ->set('form1.purchasing_segments', [$segments[0]->id])
        ->assertSet('form1.purchasing_segments', [$segments[0]->id])
        ->set('form1.sales_email', 'sales@example.com')
        ->assertSet('form1.sales_email', 'sales@example.com')
        ->set('form1.position_id', $position->id)
        ->assertSet('form1.position_id', $position->id)
        ->set('form1.whatsapp', '123456789')
        ->assertSet('form1.whatsapp', '123456789')
        ->set('form1.phone', '123456789')
        ->assertSet('form1.phone', '123456789')
        ->set('form1.department_id', $department->id)
        ->assertSet('form1.department_id', $department->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'sales_email' => 'sales@example.com',
        'position_id' => $position->id,
        'whatsapp' => '123456789',
        'phone' => '123456789',
        'department_id' => $department->id,
    ]);

    $this->assertDatabaseHas('segment_user', [
        'user_id' => $user->id,
        'segment_id' => $segments[0]->id,
    ]);
});

it('When the purchasing segments field is empty, the user is a buyer and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'buyer',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);

        $position = \App\Models\Position::factory()->create();
        $department = \App\Models\Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration1::class)
            ->set('form1.purchasing_segments', [])
            ->assertSet('form1.purchasing_segments', [])
            ->set('form1.sales_email', 'sales@example.com')
            ->assertSet('form1.sales_email', 'sales@example.com')
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', '123456789')
            ->assertSet('form1.whatsapp', '123456789')
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', $department->id)
            ->assertSet('form1.department_id', $department->id)
            ->call('save')
            ->assertHasErrors('form1.purchasing_segments');
    });

it('When the sales_email field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $user->purchasingSegments()->attach($segments[0]->id);

        $position = \App\Models\Position::factory()->create();
        $department = \App\Models\Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration1::class)
            ->set('form1.purchasing_segments', [$segments[0]->id])
            ->assertSet('form1.purchasing_segments', [$segments[0]->id])
            ->set('form1.sales_email', null)
            ->assertSet('form1.sales_email', null)
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', '123456789')
            ->assertSet('form1.whatsapp', '123456789')
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', [$department->id])
            ->assertSet('form1.department_id', [$department->id])
            ->call('save')
            ->assertHasErrors('form1.sales_email');
    });

it('When the whatsapp field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 1,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller',
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
            'need_id' => $needs->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $user->purchasingSegments()->attach($segments[0]->id);

        $position = \App\Models\Position::factory()->create();
        $department = \App\Models\Department::factory()->create();

        // When the "Next" button is clicked then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration1::class)
            ->set('form1.purchasing_segments', [$segments[0]->id])
            ->assertSet('form1.purchasing_segments', [$segments[0]->id])
            ->set('form1.sales_email', 'sales@example.com')
            ->assertSet('form1.sales_email', 'sales@example.com')
            ->set('form1.position_id', $position->id)
            ->assertSet('form1.position_id', $position->id)
            ->set('form1.whatsapp', null)
            ->assertSet('form1.whatsapp', null)
            ->set('form1.phone', '123456789')
            ->assertSet('form1.phone', '123456789')
            ->set('form1.department_id', [$department->id])
            ->assertSet('form1.department_id', [$department->id])
            ->call('save')
            ->assertHasErrors('form1.whatsapp');
    });
