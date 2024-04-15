<?php

test('When users are not logged, they should not see buyer and supplier options',
    function () {
        $this->get('/')
            ->assertDontSee('Buyer community')
            ->assertDontSee('Request a supplier')
            ->assertDontSee('Supplier Requests')
            ->assertDontSee('Recommended opportunities');
    });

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

        $this->get('/')
            ->assertDontSee('Buyer community')
            ->assertDontSee('Request a supplier')
            ->assertDontSee('Supplier Requests');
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

        $this->get('/')
            ->assertSee('Buyer community')
            ->assertSee('Request a supplier')
            ->assertSee('Supplier Requests');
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

        $this->get('/')
            ->assertSee('Recommended opportunities');
    });
