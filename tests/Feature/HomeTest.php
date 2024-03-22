<?php

test('When the user is not logged, he should not see the Buyer Community button, the Request a supplier button and the Supplier requests menu option',
    function () {
        $this->get('/')
            ->assertDontSee('Buyer community')
            ->assertDontSee('Request a supplier')
            ->assertDontSee('Supplier requests');
    });

test('When the user is logged and he is a seller, he should not see the Buyer Community button, the Request a supplier button and the Supplier requests menu option',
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
            ->assertDontSee('Supplier requests');
    });

test('When the user is logged and he is a buyer, he should not see the Buyer Community button, the Request a supplier button and the Supplier requests menu option',
    function () {

        // Given we have a logged seller user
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
            ->assertSee('Supplier requests');
    });
