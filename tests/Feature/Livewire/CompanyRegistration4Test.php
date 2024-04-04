<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('When the user is a seller, the page title is "Supply of products and services to suppliers"',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 4,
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

        livewire(\App\Livewire\CompanyRegistration4::class)
            ->assertSee('Supply of products and services to suppliers');
    });

it('When the "Remind me Later" button is clicked, then the form is hidden', function () {
    // Given a user that has completed the user registration form and the company registration form 3
    $company = \App\Models\Company::factory()->create();

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 2)
        ->update(['completed' => 1]);

    \App\Models\CompanyRegistrationForm::where('company_id', $company->id)
        ->where('form', 3)
        ->update(['completed' => 1]);

    $needs = \App\Models\Need::factory()->create([
        'type' => 'seller',
    ]);

    $user = \App\Models\User::factory()->create([
        'completed_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'company_id' => $company->id,
        'need_id' => $needs->id,
    ]);

    // Then the company registration form 4 should be shown
    actingAs($user);
    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->call('showRegistrationForm')
        ->assertSet('activeForm', 4)
        ->assertSee('Supply of products and services to suppliers')
        ->dispatch('remind-me-later')
        ->assertDontSee('Supply of products and services to suppliers');
});

it('When the "Next" button is clicked and the form is completed, then the form 5 should be shown', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create([
        'active_registration_form' => 4,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25)->format('Y-m-d H:i:s'),
        'show_registration_form' => true,
    ]);

    $user = \App\Models\User::factory()->create([
        'company_id' => $company->id,
    ]);

    $products = \App\Models\Product::factory()->count(2)->create();
    $company->products()->attach($products[0]->id);

    $clients = \App\Models\Client::factory()->count(2)->create();
    $company->products()->attach($clients[0]->id);

    // When the "Next" button is clicked and the form is completed, then the form 5 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration4::class)
        ->set('form4.catalog', 'https://www.catalog.com')
        ->assertSet('form4.catalog', 'https://www.catalog.com')
        ->set('form4.products', [$products[0]->id])
        ->assertSet('form4.products', [$products[0]->id])
        ->set('form4.clients', [$clients[0]->id])
        ->assertSet('form4.clients', [$clients[0]->id])
        ->set('form4.differential', 'This is a differential')
        ->assertSet('form4.differential', 'This is a differential')
        ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
        ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('next-registration-form');

    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'differential' => 'This is a differential',
        'video_link' => 'https://www.youtube.com/watch?v=123456',
        'catalog' => 'https://www.catalog.com',
    ]);
});

it('When the products field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 4,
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

        $products = \App\Models\Product::factory()->count(2)->create();
        $company->products()->attach($products[0]->id);

        $clients = \App\Models\Client::factory()->count(2)->create();
        $company->products()->attach($clients[0]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration4::class)
            ->set('form4.catalog', 'https://www.catalog.com')
            ->assertSet('form4.catalog', 'https://www.catalog.com')
            ->set('form4.products', [])
            ->assertSet('form4.products', [])
            ->set('form4.clients', [$clients[0]->id])
            ->assertSet('form4.clients', [$clients[0]->id])
            ->set('form4.differential', 'This is a differential')
            ->assertSet('form4.differential', 'This is a differential')
            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->call('save')
            ->assertHasErrors('form4.products');
    });

it('When the clients field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create([
            'active_registration_form' => 4,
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

        $products = \App\Models\Product::factory()->count(2)->create();
        $company->products()->attach($products[0]->id);

        $clients = \App\Models\Client::factory()->count(2)->create();
        $company->products()->attach($clients[0]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration4::class)
            ->set('form4.catalog', 'https://www.catalog.com')
            ->assertSet('form4.catalog', 'https://www.catalog.com')
            ->set('form4.products', [$products[0]->id])
            ->assertSet('form4.products', [$products[0]->id])
            ->set('form4.clients', [])
            ->assertSet('form4.clients', [])
            ->set('form4.differential', 'This is a differential')
            ->assertSet('form4.differential', 'This is a differential')
            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->call('save')
            ->assertHasErrors('form4.clients');
    });
