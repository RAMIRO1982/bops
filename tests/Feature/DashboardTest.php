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

it('when the user has an incomplete registration form and the user registration_reminder is more than 24 hours then the active registration form should be shown',
    function () {
        // Given a user and with an incomplete registration form
        $user = \App\Models\User::factory()
            ->buyer()
            ->create([
                'registration_reminder' => \Carbon\Carbon::now()->subHours(25)
            ]);

        // Then the reminder modal should be shown
        \Pest\Laravel\actingAs($user)
            ->get(route('dashboard'))
            ->assertSee(__('Make your searches more efficient!'))
            ->assertSee(__('A little more information will allow us to provide more relevant data and connections.'));
    });

