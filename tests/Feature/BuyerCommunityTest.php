<?php

use App\Models\BuyerPublication;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;

test('only buyers can see the buyer community page', function () {

    $this->get(route('buyer-communities.index'))
        ->assertRedirect('/login');

    $user = User::factory()->buyer()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Posts from the buyer community'));
});

test('buyer can see the input to ask or share', function () {
    $user = User::factory()->buyer()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('What do you want to ask or share?'));
});

test('buyer should see a modal when clicking the input to ask or share', function () {
    $user = User::factory()->buyer()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('What do you want to ask or share?'))
        ->assertSee(__('Ask the community a question, for example:'))
        ->assertSee(__('Can you give me opinions or references about this supplier?'))
        ->assertSee(__('Does anyone have a contact for this supplier?'))
        ->assertSee(__('How to evaluate suppliers of...?'))
        ->assertSee(__('If you need a supplier recommendation, request it here'))
        ->assertSee(__('Share information, for example:'))
        ->assertSee(__('Good practices for managing contracts...'))
        ->assertSee(__('I have a job offer'));
});

test('buyer should see the type of post', function () {
    $user = User::factory()->buyer()->create();

    SupplierRequest::factory()->active()->create([
        'network_buyers' => true,
    ]);

    BuyerPublication::factory()->create();

    $this->actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Supplier request'))
        ->assertSee(__('Publication'));
});

test('buyer can reply to a post', function () {
    $user = User::factory()->buyer()->create();

    BuyerPublication::factory()->create();

    actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Enter comment'));
});

test('buyer should see the volt component on the page buyerpost', function () {
    $user = User::factory()->buyer()->create();

    actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSeeVolt('create-buyer-publication');
});

//if a publication is a reply, the buyer should see the parent publication
test('buyer should see the parent publication when a publication is a reply', function () {
    $user = User::factory()->buyer()->create();

    $buyerPublication = BuyerPublication::factory()->create();

    BuyerPublication::factory()->create([
        'buyer_publication_id' => $buyerPublication->id,
    ]);

    actingAs($user)
        ->get(route('buyer-communities.index'))
        ->assertSee($buyerPublication->content);
});

