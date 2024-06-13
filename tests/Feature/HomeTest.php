<?php

test('When sellers are logged, they should not see buyers things',
    function () {

        // Given we have a logged seller user
        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller'
        ]);

        $user = \App\Models\User::factory()->create([
            'need_id' => $needs->id
        ]);

        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertDontSee(__('Buyer community'))
            ->assertDontSee(__('Request a supplier'))
            ->assertDontSee(__('Supplier Requests'));
    });

test('When buyers are logged, they should see buyers options',
    function () {

        // Given we have a logged buyer user
        $needs = \App\Models\Need::factory()->create([
            'type' => 'buyer'
        ]);

        $user = \App\Models\User::factory()->create([
            'need_id' => $needs->id
        ]);

        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertSee(__('Buyer community'))
            ->assertSee(__('Request a supplier'))
            ->assertSee(__('Supplier Requests'));
    });

test('When sellers are logged, they should see sellers options',
    function () {

        // Given we have a logged seller user
        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller'
        ]);

        $user = \App\Models\User::factory()->create([
            'need_id' => $needs->id
        ]);

        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertSee(__('Recommended opportunities'));
    });

test('When sellers are logged, they should see buttons to see request details and apply to the request', function () {

        // Given we have a logged seller user and a supplier request
        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller'
        ]);

        $user = \App\Models\User::factory()->create([
            'need_id' => $needs->id
        ]);

        \App\Models\SupplierRequest::factory()->create();

        $this->actingAs($user);

        $this->get(route('dashboard'))
            ->assertSee(__('Apply'));
    });

test('When a guest visit the homepage, should see the company rating', function () {
    // Given a company and a logged user
    $company = \App\Models\Company::factory()->create(['confirmed' => 1]);

    $user = \App\Models\User::factory()->create(['email_verified_at' => now()]);
    \Pest\Laravel\actingAs($user);

    // When a guest visit the homepage, should see the company rating
    \Pest\Laravel\get(route('dashboard'))
        ->assertSee($company->getRating())
        ->assertSee($company->reviews()->count())
        ->assertSee(__('reviews'));
});

test('users can see the messages icon', function () {

    $this->get(route('dashboard'))
        ->assertDontSee(__('Messages'));

    // Given we have a logged user
    $user = \App\Models\User::factory()->create();

    $this->actingAs($user);

    // When the user visit the homepage
    $this->get(route('dashboard'))
        ->assertSee(__('Messages'));
});
