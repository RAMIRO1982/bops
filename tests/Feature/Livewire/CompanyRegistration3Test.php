<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);


it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 3,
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
        ->assertDontSee('Location and Contact');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'active_registration_form' => 3,
        'show_registration_form' => false,
    ]);
});

it('When the "Next" button is clicked and the form is completed, then the form 4 should be shown', function () {
    // Given a user and an incomplete company with a segment
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 3,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $locations = \App\Models\City::factory()->count(2)->create();
    $company->locations()->attach($locations[0]->id);

    $coverages = \App\Models\Coverage::all();
    $company->coverages()->attach($coverages[1]->id);

    // When the "Next" button is clicked and the form is completed, then the form 4 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration3::class)
        ->set('form3.locations', [$locations[0]->id])
        ->assertSet('form3.locations', [$locations[0]->id])
        ->set('form3.address', 'This is an address')
        ->assertSet('form3.address', 'This is an address')
        ->set('form3.coverages', [$coverages[1]->id])
        ->assertSet('form3.coverages', [$coverages[1]->id])
        ->set('form3.sales_email1', 'sales1@mail.com')
        ->assertSet('form3.sales_email1', 'sales1@mail.com')
        ->set('form3.sales_email2', 'sales2@mail.com')
        ->assertSet('form3.sales_email2', 'sales2@mail.com')
        ->set('form3.purchase_email1', 'purchase1@mail.com')
        ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
        ->set('form3.purchase_email2', 'purchase2@mail.com')
        ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
        ->set('form3.whatsapp1', '123456789')
        ->assertSet('form3.whatsapp1', '123456789')
        ->set('form3.whatsapp2', '987654321')
        ->assertSet('form3.whatsapp2', '987654321')
        ->set('form3.phone1', '123456789')
        ->assertSet('form3.phone1', '123456789')
        ->set('form3.phone2', '987654321')
        ->assertSet('form3.phone2', '987654321')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'address' => 'This is an address',
        'sales_email1' => 'sales1@mail.com',
        'sales_email2' => 'sales2@mail.com',
        'purchase_email1' => 'purchase1@mail.com',
        'purchase_email2' => 'purchase2@mail.com',
        'whatsapp1' => '123456789',
        'whatsapp2' => '987654321',
        'phone1' => '123456789',
        'phone2' => '987654321'
    ]);

    $this->assertDatabaseHas('city_company', [
        'company_id' => $company->id,
        'city_id' => $locations[0]->id,
    ]);

    $this->assertDatabaseHas('company_coverage', [
        'company_id' => $company->id,
        'coverage_id' => $coverages[1]->id,
    ]);
});

it('When the location input is empty and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed and the location is empty, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [])
            ->assertSet('form3.locations', [])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.locations');
    });

it('When the coverages is empty, the user is buyer and the "Next" button is clicked, then the form 4 should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a buyer and the form is completed and the coverages is empty, then the form 4 should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [])
            ->assertSet('form3.coverages', [])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('next-registration-form');

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'address' => 'This is an address',
            'sales_email1' => 'sales1@mail.com',
            'sales_email2' => 'sales2@mail.com',
            'purchase_email1' => 'purchase1@mail.com',
            'purchase_email2' => 'purchase2@mail.com',
            'whatsapp1' => '123456789',
            'whatsapp2' => '987654321',
            'phone1' => '123456789',
            'phone2' => '987654321'
        ]);

        $this->assertDatabaseHas('city_company', [
            'company_id' => $company->id,
            'city_id' => $locations[0]->id,
        ]);
    });

it('When the coverages is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        // When the "Next" button is clicked, the user is a seller and the form is completed and the coverages is empty then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [])
            ->assertSet('form3.coverages', [])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.coverages');
    });

it('When the purchase email is empty, the user is a buyer and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', null)
            ->assertSet('form3.purchase_email1', null)
            ->set('form3.purchase_email2', '')
            ->assertSet('form3.purchase_email2', '')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.purchase_email1');
    });

it('When the purchase email is empty, the user is a seller and the "Next" button is clicked, then no error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then no error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', null)
            ->assertSet('form3.purchase_email1', null)
            ->set('form3.purchase_email2', '')
            ->assertSet('form3.purchase_email2', '')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasNoErrors();
    });

it('When the sales email is empty, the user is a buyer and the "Next" button is clicked, then no error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then no error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', null)
            ->assertSet('form3.sales_email1', null)
            ->set('form3.sales_email2', 'sales2@gmail.com')
            ->assertSet('form3.sales_email2', 'sales2@gmail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasNoErrors();
    });

it('When the sales email is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', null)
            ->assertSet('form3.sales_email1', null)
            ->set('form3.sales_email2', '')
            ->assertSet('form3.sales_email2', '')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.sales_email1');
    });

it('When the whatsapp field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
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

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', null)
            ->assertSet('form3.whatsapp1', null)
            ->set('form3.whatsapp2', null)
            ->assertSet('form3.whatsapp2', null)
            ->set('form3.phone1', '123456789')
            ->assertSet('form3.phone1', '123456789')
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.whatsapp1');
    });

it('When the phone field is empty and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company with a segment
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 3,
            'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
            'show_registration_form' => true,
        ]);

        $user = \App\Models\User::factory()->create([
            'company_id' => $company->id,
        ]);

        $locations = \App\Models\City::factory()->count(2)->create();
        $company->locations()->attach($locations[0]->id);

        $coverages = \App\Models\Coverage::all();
        $company->coverages()->attach($coverages[1]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration3::class)
            ->set('form3.locations', [$locations[0]->id])
            ->assertSet('form3.locations', [$locations[0]->id])
            ->set('form3.address', 'This is an address')
            ->assertSet('form3.address', 'This is an address')
            ->set('form3.coverages', [$coverages[1]->id])
            ->assertSet('form3.coverages', [$coverages[1]->id])
            ->set('form3.sales_email1', 'sales1@mail.com')
            ->assertSet('form3.sales_email1', 'sales1@mail.com')
            ->set('form3.sales_email2', 'sales2@mail.com')
            ->assertSet('form3.sales_email2', 'sales2@mail.com')
            ->set('form3.purchase_email1', 'purchase1@mail.com')
            ->assertSet('form3.purchase_email1', 'purchase1@mail.com')
            ->set('form3.purchase_email2', 'purchase2@mail.com')
            ->assertSet('form3.purchase_email2', 'purchase2@mail.com')
            ->set('form3.whatsapp1', '123456789')
            ->assertSet('form3.whatsapp1', '123456789')
            ->set('form3.whatsapp2', '987654321')
            ->assertSet('form3.whatsapp2', '987654321')
            ->set('form3.phone1', null)
            ->assertSet('form3.phone1', null)
            ->set('form3.phone2', '987654321')
            ->assertSet('form3.phone2', '987654321')
            ->call('save')
            ->assertHasErrors('form3.phone1');
    });
