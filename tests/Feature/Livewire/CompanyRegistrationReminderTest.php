<?php

use App\Livewire\CompanyRegistrationReminder;
use App\Models\Company;
use App\Models\CompanyRegistrationForm;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\User;
use Illuminate\Support\Carbon;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->company = Company::factory()->create();
    $this->coverages = Coverage::factory(3)->create();
    $this->segments = Segment::factory(3)->create();
});

it('when a buyer clicks the "Remind me later" button, the component should be hidden for the next 24 hours',
    function () {
        // Given a buyer and with an incomplete registration form
        $buyer = User::factory()
            ->buyer()
            ->recycle($this->company)
            ->create([
                'registration_reminder' => Carbon::now()->subHours(25),
            ]);

        // When visiting the dashboard page
        actingAs($buyer);

        // Then the modal should be hidden for the next 24 hours
        livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->assertSee(__('Make your searches more efficient!'))
            ->dispatch('remind-me-later')
            ->assertDontSee(__('Make your searches more efficient!'));
    });

it('when a seller clicks the "Next" button, then the reminder message should be hidden',
    function () {
        // Given a seller and with an incomplete registration form
        $seller = User::factory()
            ->seller()
            ->recycle($this->company)
            ->create([
                'registration_reminder' => Carbon::now()->subHours(25),
            ]);

        actingAs($seller);

        // Then the reminder message should be hidden
        livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
            ->assertSee(__('Increase your sales opportunities!'))
            ->dispatch('next-registration-form')
            ->assertDontSee(__('Increase your sales opportunities!'));
    });

test('if a buyer registration form needs to be completed, then it should appeared', function () {
    // Given a buyer that needs to complete the user registration form
    $buyer = User::factory()
        ->buyer()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 0,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // When visiting the dashboard page
    actingAs($buyer);

    // Then the reminder message should be shown with the buyer information form
    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSee(__('Make your searches more efficient!'))
        ->assertSet('activeForm', 1)
        ->assertSee(__('Buyer Information'));
});

test('if the active registration form 2 is not completed, then the company registration form 2 should appeared', function () {
    // Given a user that has not completed the company registration form 2
    $user = User::factory()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // Then the company registration form 2 should be shown
    actingAs($user);

    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSet('activeForm', 2)
        ->assertSee(__('Company Details'));
});

test('if a seller has completed the company registration form 3, then the company registration form 4 should appeared', function () {
    // Given a user that has completed the company registration form 3
    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->seller()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // Then the company registration form 4 should be shown
    actingAs($user);

    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSet('activeForm', 4)
        ->assertSee(__('Supply of products and services to suppliers'));
});

test('if a buyer has completed the company registration form 3, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the company registration form 3
    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->buyer()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the company registration form 4, then the company registration form 5 should appeared', function () {
    // Given a user that has completed the company registration form 4
    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // Then the company registration form 5 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSet('activeForm', 5)
        ->assertSee(__('Documentation and administrative information'));
});

test('if the user has completed the company registration form 5, then the company registration form 6 should appeared', function () {
    // Given a user that has completed the company registration form 5
    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 4)
        ->update(['completed' => 1]);

    CompanyRegistrationForm::where('company_id', $this->company->id)
        ->where('form', 5)
        ->update(['completed' => 1]);

    $user = User::factory()
        ->recycle($this->company)
        ->create([
            'completed_registration_form' => 1,
            'registration_reminder' => Carbon::now()->subHours(25),
        ]);

    // Then the company registration form 6 should be shown
    actingAs($user);
    livewire(CompanyRegistrationReminder::class, ['coverages' => $this->coverages, 'segments' => $this->segments])
        ->assertSet('activeForm', 6)
        ->assertSee(__('Company Logo'));
});
