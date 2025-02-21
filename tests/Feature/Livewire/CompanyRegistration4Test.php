<?php

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('When the user is a seller, the page title is "Supply of products and services to suppliers"',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->seller()->for($company)->create();

        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration4::class)
            ->assertSee(__('Supply of products and services to suppliers'));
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

    $user = \App\Models\User::factory()->seller()->for($company)->create([
        'completed_registration_form' => 1,
        'registration_reminder' => \Carbon\Carbon::now()->subHours(25),
    ]);

    // Then the company registration form 4 should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistrationReminder::class)
        ->assertSet('activeForm', 4)
        ->assertSee(__('Supply of products and services to suppliers'))
        ->dispatch('remind-me-later')
        ->assertDontSee(__('Supply of products and services to suppliers'));
});

it('When the "Next" button is clicked and the form is completed, then the form 5 should be shown', function () {
    // Given a user and an incomplete company
    $company = \App\Models\Company::factory()->create();

    $user = \App\Models\User::factory()->for($company)->create();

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

// it('When the products field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
//    function () {
//        // Given a user and an incomplete company
//        $company = \App\Models\Company::factory()->create();
//        $user = \App\Models\User::factory()->seller()->for($company)->create();
//
//        $products = \App\Models\Product::factory()->count(2)->create();
//        $company->products()->attach($products[0]->id);
//
//        $clients = \App\Models\Client::factory()->count(2)->create();
//        $company->products()->attach($clients[0]->id);
//
//        // When the "Next" button is clicked and the form is completed, then the error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\CompanyRegistration4::class)
//            ->set('form4.catalog', 'https://www.catalog.com')
//            ->assertSet('form4.catalog', 'https://www.catalog.com')
//            ->set('form4.products', [])
//            ->assertSet('form4.products', [])
//            ->set('form4.clients', [$clients[0]->id])
//            ->assertSet('form4.clients', [$clients[0]->id])
//            ->set('form4.differential', 'This is a differential')
//            ->assertSet('form4.differential', 'This is a differential')
//            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
//            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
//            ->call('save')
//            ->assertHasErrors('form4.products');
//    });

// it('When the clients field is empty, the user is a seller and the "Next" button is clicked, then the error message should be shown',
//    function () {
//        // Given a user and an incomplete company
//        $company = \App\Models\Company::factory()->create();
//        $user = \App\Models\User::factory()->seller()->for($company)->create();
//
//        $products = \App\Models\Product::factory()->count(2)->create();
//        $company->products()->attach($products[0]->id);
//
//        $clients = \App\Models\Client::factory()->count(2)->create();
//        $company->products()->attach($clients[0]->id);
//
//        // When the "Next" button is clicked and the form is completed, then the error message should be shown
//        actingAs($user);
//
//        livewire(\App\Livewire\CompanyRegistration4::class)
//            ->set('form4.catalog', 'https://www.catalog.com')
//            ->assertSet('form4.catalog', 'https://www.catalog.com')
//            ->set('form4.products', [$products[0]->id])
//            ->assertSet('form4.products', [$products[0]->id])
//            ->set('form4.clients', [])
//            ->assertSet('form4.clients', [])
//            ->set('form4.differential', 'This is a differential')
//            ->assertSet('form4.differential', 'This is a differential')
//            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
//            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
//            ->call('save')
//            ->assertHasErrors('form4.clients');
//    });

it('When the differential field is bigger than 1000 characters, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->seller()->for($company)->create();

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
            ->set('form4.clients', [])
            ->assertSet('form4.clients', [])
            ->set('form4.differential', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->assertSet('form4.differential', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->call('save')
            ->assertHasErrors('form4.differential');
    });

it('When the video_link field is bigger than 255 characters, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->seller()->for($company)->create();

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
            ->set('form4.clients', [])
            ->assertSet('form4.clients', [])
            ->set('form4.differential', 'This is a differential')
            ->assertSet('form4.differential', 'This is a differential')
            ->set('form4.video_link', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->assertSet('form4.video_link', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->call('save')
            ->assertHasErrors('form4.video_link');
    });

it('When the catalog field is bigger than 255 characters, the user is a seller and the "Next" button is clicked, then the error message should be shown',
    function () {
        // Given a user and an incomplete company
        $company = \App\Models\Company::factory()->create();
        $user = \App\Models\User::factory()->seller()->for($company)->create();

        $products = \App\Models\Product::factory()->count(2)->create();
        $company->products()->attach($products[0]->id);

        $clients = \App\Models\Client::factory()->count(2)->create();
        $company->products()->attach($clients[0]->id);

        // When the "Next" button is clicked and the form is completed, then the error message should be shown
        actingAs($user);

        livewire(\App\Livewire\CompanyRegistration4::class)
            ->set('form4.catalog', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->assertSet('form4.catalog', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit ipsum, laboriosam molestias non quam quidem sapiente. Ab animi commodi corporis cumque cupiditate dolorum error molestiae praesentium ratione, saepe tempore veniam.')
            ->set('form4.products', [])
            ->assertSet('form4.products', [])
            ->set('form4.clients', [])
            ->assertSet('form4.clients', [])
            ->set('form4.differential', 'This is a differential')
            ->assertSet('form4.differential', 'This is a differential')
            ->set('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->assertSet('form4.video_link', 'https://www.youtube.com/watch?v=123456')
            ->call('save')
            ->assertHasErrors('form4.catalog');
    });

it('if it is a reminder, reminder text should be shown', function () {
    // Given a user and an incomplete company
    $user = \App\Models\User::factory()
        ->buyer()
        ->for(\App\Models\Company::factory()->create())
        ->create();

    // When the user visits the component, then the reminder text should be shown
    actingAs($user);

    livewire(\App\Livewire\CompanyRegistration4::class)
        ->set('reminder', true)
        ->assertSee(__('Make your searches more efficient!'))
        ->assertSee(__('A little more information will allow us to provide more relevant data and connections.'));
});
