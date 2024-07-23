<?php

use App\Models\User;

test('When sellers are logged, they should see sellers options',
    function () {

        // Given we have a logged seller user
        $needs = \App\Models\Need::factory()->create([
            'type' => 'seller'
        ]);

        $user = User::factory()->create([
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

        $user = User::factory()->create([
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
    $user = User::factory()->create();

    $this->actingAs($user);

    // When the user visit the homepage
    $this->get(route('dashboard'))
        ->assertSee(__('Messages'));
});

it('when the user has an incomplete registration form and the user registration_reminder is more than 24 hours then the active registration form should be shown',
    function () {
        // Given a user and with an incomplete registration form
        $user = User::factory()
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

