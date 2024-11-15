<?php

use App\Models\BuyerPublication;
use App\Models\Community;
use App\Models\SupplierRequest;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->buyer = User::factory()->buyer()->create();
});

test('only buyers can see the buyer community page', function () {

    $this->get(route('buyer-communities.index'))
        ->assertRedirect('/login');

    $this->actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('The entire BOPS community'));
});

test('if a buyer belong to a community, the page heading change', function () {

    $community = Community::factory()->create();
    $this->buyer->update(['community_id' => $community->id]);

    $this->actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Community') . ': ' . $community->name);
});

test('buyer can see the input to ask or share', function () {

    $this->actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('What do you want to ask or share?'));
});

test('buyer should see a modal when clicking the input to ask or share', function () {

    $this->actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('What do you want to ask or share?'))
        ->assertSee(__('Ask the community a question, for example:'))
        ->assertSee(__('Can you give me opinions or references about this supplier?'))
        ->assertSee(__('Does anyone have a contact for this supplier?'))
        ->assertSee(__('How to evaluate suppliers of...?'))
        ->assertSee(__('If you need a supplier recommendation, request it'))
        ->assertSee(__('Share information, for example:'))
        ->assertSee(__('Good practices for managing contracts...'))
        ->assertSee(__('I have a job offer'));
});

test('buyer should see the type of post', function () {

    SupplierRequest::factory()->active()->create([
        'network_buyers' => true,
    ]);

    BuyerPublication::factory()->create();

    $this->actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Supplier request'))
        ->assertSee(__('Publication'));
});

test('buyer can reply to a post', function () {

    BuyerPublication::factory()->create();

    actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Enter comment'));
});

test('buyer should see the volt component on the page buyerpost', function () {

    actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSeeVolt('create-buyer-publication');
});

//if a publication is a reply, the buyer should see the parent publication
test('buyer should see the parent publication when a publication is a reply', function () {

    $buyerPublication = BuyerPublication::factory()->create();

    BuyerPublication::factory()->create([
        'buyer_publication_id' => $buyerPublication->id,
    ]);

    actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee($buyerPublication->content);
});

test('buyer can see a list of shortcuts', function () {
    actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSee(__('Your shortcuts'))
        ->assertSee(__('The entire BOPS community'))
        ->assertSee(__('Requests in your interest categories'))
        ->assertSee(__('Publications in your business sector'));
});

test('buyer should see the community members livewire component', function () {
    actingAs($this->buyer)
        ->get(route('buyer-communities.index'))
        ->assertSeeLivewire('community-members');
});
