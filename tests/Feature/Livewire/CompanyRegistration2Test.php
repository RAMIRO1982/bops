<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);


it('When the form is shown for the first time, the industry and segments fields should have values', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 2,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $segments = \App\Models\Segment::factory()->count(2)->create();
    $company->segments()->attach($segments[0]->id);

    // When the form is shown for the first time, the industry and segments fields should have values
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration2::class)
        ->set('form2.industry', $segments[0]->service_id)
        ->assertSet('form2.industry', $segments[0]->service_id)
        ->assertSee($segments[0]->industry->name)
        ->assertSet('form2.segments', [$segments[0]->id])
        ->assertSee($segments[0]->name)
        ->assertNotSet('form2.segments', [$segments[1]->id])
        ->assertDontSee($segments[1]->name);
});

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 2,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);


    // When the "Remind me Later" button is clicked, then the form is hidden
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->dispatch('remind-me-later')
        ->assertDontSee('Company Details');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'active_registration_form' => 2,
        'show_registration_form' => false,
    ]);
});

it('When the "Next" button is clicked and the form is completed, then the form 3 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 2,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $segments = \App\Models\Segment::factory()->count(2)->create();
    $company->segments()->attach($segments[0]->id);

    $activity = \App\Models\Activity::factory()->create();
    $company->activities()->attach($activity->id);

    // When the "Next" button is clicked and the form is completed, then the form 3 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration2::class)
        ->set('form2.website', 'https://www.bops.com')
        ->assertSet('form2.website', 'https://www.bops.com')
        ->set('form2.industry', $segments[0]->industry_id)
        ->assertSet('form2.industry', $segments[0]->industry_id)
        ->assertSet('form2.segments', [$segments[0]->id])
        ->assertSet('form2.activities', [$activity->id])
        ->set('form2.type_clients', 'B2C')
        ->assertSet('form2.type_clients', 'B2C')
        ->set('form2.foundation_year', 2024)
        ->assertSet('form2.foundation_year', 2024)
        ->set('form2.tax_id', '123456789')
        ->assertSet('form2.tax_id', '123456789')
        ->set('form2.description', 'This is a description')
        ->assertSet('form2.description', 'This is a description')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'website' => 'https://www.bops.com',
        'type_clients' => 'B2C',
        'foundation_year' => 2024,
        'tax_id' => '123456789',
        'description' => 'This is a description',
    ]);

    $this->assertDatabaseHas('activity_company', [
        'company_id' => $company->id,
        'activity_id' => $activity->id,
    ]);

    $this->assertDatabaseHas('company_segment', [
        'company_id' => $company->id,
        'segment_id' => $segments[0]->id,
    ]);
});

it('When the website input is not a valid url, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the website is not Ok, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'lalala')
            ->assertSet('form2.website', 'lalala')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.website');
    });

it('When the industry combo is empty, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the industry is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', null)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.industry');
    });

it('When the segment multi combo is empty, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the segments is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.segments');
    });

it('When the activity multi combo is empty, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        // When the "Next" button is clicked and the form is completed and the activities is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.activities');
    });

it('When the client type combo is empty, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the client types is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.type_clients', null)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.type_clients');
    });

it('When the foundation input is greater the current year, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the foundation year greater than the current year, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.foundation_year', \Carbon\Carbon::now()->year + 1)
            ->assertSet('form2.foundation_year', \Carbon\Carbon::now()->year + 1)
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', 'This is a description')
            ->assertSet('form2.description', 'This is a description')
            ->call('save')
            ->assertHasErrors('form2.foundation_year');
    });

it('When the description field is empty, when the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segments = \App\Models\Segment::factory()->count(2)->create();
        $company->segments()->attach($segments[0]->id);

        $activity = \App\Models\Activity::factory()->create();
        $company->activities()->attach($activity->id);

        // When the "Next" button is clicked and the form is completed and the description is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration2::class)
            ->set('form2.website', 'https://www.bops.com')
            ->assertSet('form2.website', 'https://www.bops.com')
            ->set('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.industry', $segments[0]->industry_id)
            ->assertSet('form2.segments', [$segments[0]->id])
            ->assertSet('form2.activities', [$activity->id])
            ->set('form2.type_clients', 'B2C')
            ->assertSet('form2.type_clients', 'B2C')
            ->set('form2.foundation_year', 2024)
            ->assertSet('form2.foundation_year', 2024)
            ->set('form2.tax_id', '123456789')
            ->assertSet('form2.tax_id', '123456789')
            ->set('form2.description', null)
            ->call('save')
            ->assertHasErrors('form2.description');
    });
