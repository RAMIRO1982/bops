<?php

use App\Livewire\CompanyRegistrationContinue;
use App\Models\{Company, Segment, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use function Pest\Livewire\livewire;
use function Pest\Laravel\{actingAs};

uses(RefreshDatabase::class);

it('show modal to continue completing company information when active_registration_form is not null and has registration_reminder more that the last 24 hours',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');
    });

it('hide modal to continue completing company information when active_registration_form is null', function () {
    // Given a user and an incomplete company with a registration reminder
    $company = Company::factory()->create([
        'active_registration_form' => null,
    ]);

    $user = User::factory()->create([
        'company_id' => $company->id,
    ]);

    // When visiting the home page, then the modal should not be shown
    actingAs($user)
        ->get(route('home'))
        ->assertDontSee('Complete your company information');
});

it('hide modal to continue completing company information when has registration_reminder is in the last 24 hours',
    function () {
        // Given a user and an incomplete company with a registration reminder
        $company = Company::factory()->create([
            'registration_reminder' => now()->subHours(23)->format('Y-m-d H:i:s'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should not be shown
        actingAs($user)
            ->get(route('home'))
            ->assertDontSee('Complete your company information');
    });

it('when click remind me later on modal to continue completing company information, modal should not be shown for the next 24 hours',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');

        livewire(CompanyRegistrationContinue::class)
            ->call('remindMeLater')
            ->assertDontSee('Complete your company information');
    });

it('when click "Yes, sure!" on modal to continue completing company information, user should be see the active_registration_form',
    function () {
        // Given a user and an incomplete company
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        // When visiting the home page, then the modal should be shown
        actingAs($user)
            ->get(route('home'))
            ->assertSee('Complete your company information');

        livewire(CompanyRegistrationContinue::class)
            ->call('showRegistrationForm')
            ->assertSet('showModal', $company->active_registration_form);
    });

it('when the user change company data in registration form 02, the company should be updated',
    function () {
        // Given a user, an incomplete company and a segment
        $company = Company::factory()->create([
            'active_registration_form' => 2,
            'registration_reminder' => Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
        ]);

        $segment = Segment::factory()->create();

        $foundations = \App\Models\Foundation::factory()->count(2)->create();

        // When the user change company data in registration form 02, the company should be updated
        actingAs($user);

        livewire(CompanyRegistrationContinue::class)
            ->call('showRegistrationForm')
            ->set('form.website', 'https://www.bops.com')
            ->assertSet('form.website', 'https://www.bops.com')
            ->set('form.public', 1)
            ->assertSet('form.public', 1)
            ->set('form.foundation_id', $foundations[1]->id)
            ->assertSet('form.foundation_id', $foundations[1]->id)
            ->set('form.type_clients', 'B2C')
            ->assertSet('form.type_clients', 'B2C')
            ->set('form.industry', $segment->service_id)
            ->assertSet('form.industry', $segment->service_id)
            ->set('form.segments', [$segment->id])
            ->assertSet('form.segments', [$segment->id])
            ->dispatch('add-company-segment', $segment->id)
            ->set('form.description', 'This is a description')
            ->assertSet('form.description', 'This is a description')
            ->call('saveCompany');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'website' => 'https://www.bops.com',
            'public' => 1,
            'foundation_id' => $foundations[1]->id,
            'type_clients' => 'B2C',
            'description' => 'This is a description',
        ]);

        $this->assertDatabaseHas('company_segment', [
            'company_id' => $company->id,
            'segment_id' => $segment->id,
        ]);
    });
