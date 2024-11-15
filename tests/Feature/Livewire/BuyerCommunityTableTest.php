<?php

use App\Models\Community;
use App\Livewire\BuyerCommunityTable;
use App\Models\BuyerPost;
use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;
use Carbon\Carbon;
use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('given supplier requests, the correct supplier request should appear on the list', function () {

    // Given a user and 2 supplier requests
    $supplierRequest01 = SupplierRequest::factory()->create(['network_buyers' => true]);
    $supplierRequest02 = SupplierRequest::factory()->create(['network_buyers' => false]);

    // When the user access the buyer community page, the correct supplier request should appear on the list
    livewire(BuyerCommunityTable::class)
        ->assertSee($supplierRequest01->required_product)
        ->assertDontSee($supplierRequest02->required_product);
});

it('when a date range is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $todaySupplierRequest = SupplierRequest::factory()->create([
        'created_at' => Carbon::now(),
        'network_buyers' => true,
    ]);

    $yesterdaySupplierRequest = SupplierRequest::factory()->create([
        'created_at' => Carbon::now()->subDay(),
        'network_buyers' => true,
    ]);

    BuyerPost::where('postable_id', $yesterdaySupplierRequest->id)
        ->update(['created_at' => $yesterdaySupplierRequest->created_at]);

    // When a date range is searched, the correct supplier request should appear on the table list
    livewire(BuyerCommunityTable::class)
        ->call('addFilter', Carbon::now()->format('d/m/Y').' - '.Carbon::now()->format('d/m/Y'), 'date_ranges')
        ->assertSet('date_ranges', [Carbon::now()->format('d/m/Y').' - '.Carbon::now()->format('d/m/Y')])
        ->assertSee($todaySupplierRequest->required_product)
        ->assertDontSee($yesterdaySupplierRequest->required_product);
});

it('when a segment is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $segment = Segment::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create(['network_buyers' => true]);
    $supplierRequest1->segments()->attach($segment->id);

    $supplierRequest2 = SupplierRequest::factory()->create(['network_buyers' => true]);

    // When a segment is searched, the correct supplier request should appear on the table list
    livewire(BuyerCommunityTable::class)
        ->call('addFilter', $supplierRequest1->segments->first()->id, 'segments')
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('when a coverage is searched, the correct supplier request should appear on the table list', function () {

    // Given a user and 2 supplier requests
    $coverage = Coverage::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create(['network_buyers' => true]);
    $supplierRequest1->coverages()->attach($coverage->id);

    $supplierRequest2 = SupplierRequest::factory()->create(['network_buyers' => true]);

    // When a coverage is searched, the correct supplier request should appear on the table list
    livewire(BuyerCommunityTable::class)
        ->call('addFilter', $coverage->id, 'coverages')
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});

it('When the clean filters button is clicked, no filter is set', function () {

    // Given a user and 2 supplier requests
    $coverage = Coverage::factory()->create();
    $segment = Segment::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->create(['network_buyers' => true]);
    $supplierRequest1->coverages()->attach($coverage);
    $supplierRequest1->segments()->attach($segment);

    SupplierRequest::factory()->create(['network_buyers' => true]);

    // When the clean filters button is clicked, no filter is set
    livewire(BuyerCommunityTable::class)
        ->set('date_ranges', [Carbon::now()->subDay()->format('d/m/Y').' - '.Carbon::now()->format('d/m/Y')])
        ->assertSet('date_ranges', [Carbon::now()->subDay()->format('d/m/Y').' - '.Carbon::now()->format('d/m/Y')])
        ->set('segments', [$supplierRequest1->segments->first()->id])
        ->assertSet('segments', [$supplierRequest1->segments->first()->id])
        ->set('coverages', [$supplierRequest1->coverages->first()->id])
        ->assertSet('coverages', [$supplierRequest1->coverages->first()->id])
        ->dispatch('clear-filters')
        ->assertSet('date_ranges', [])
        ->assertSet('segments', [])
        ->assertSet('coverages', []);
});

// A buyer only sees supplier requests that are part of his community
it('a buyer only sees supplier requests that are part of his community', function () {

    // Given a community and two users, one of them is part of the community
    $community = Community::factory()->create();
    $this->user->update(['community_id' => $community->id]);
    $user01 = User::factory()->create(['community_id' => $community->id]);
    $user02 = User::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->recycle($user01)->create(['network_buyers' => true]);
    $supplierRequest2 = SupplierRequest::factory()->recycle($user02)->create(['network_buyers' => true]);

    // When the user access the buyer community page, the correct supplier request should appear on the list
    livewire(BuyerCommunityTable::class)
        ->assertSet('communityId', $community->id)
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});


// When the buyer selects all the communities, he sees all the supplier requests
it('when the buyer selects all the communities, he sees all the supplier requests', function () {

    // Given a community and two users, one of them is part of the community
    $community = Community::factory()->create();
    $this->user->update(['community_id' => $community->id]);
    $user01 = User::factory()->create(['community_id' => $community->id]);
    $user02 = User::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->recycle($user01)->create(['network_buyers' => true]);
    $supplierRequest2 = SupplierRequest::factory()->recycle($user02)->create(['network_buyers' => true]);

    // When the user access the buyer community page, the correct supplier request should appear on the list
    livewire(BuyerCommunityTable::class)
        ->dispatch('clear-communities')
        ->assertSet('communityId', null)
        ->assertSee($supplierRequest1->required_product)
        ->assertSee($supplierRequest2->required_product);
});

// When the buyer selects all the communities and then selects a specific community, he sees only the supplier requests from that community
it('when the buyer selects all the communities and then selects a specific community, he sees only the supplier requests from that community', function () {

    // Given a community and two users, one of them is part of the community
    $community = Community::factory()->create();
    $this->user->update(['community_id' => $community->id]);
    $user01 = User::factory()->create(['community_id' => $community->id]);
    $user02 = User::factory()->create();

    $supplierRequest1 = SupplierRequest::factory()->recycle($user01)->create(['network_buyers' => true]);
    $supplierRequest2 = SupplierRequest::factory()->recycle($user02)->create(['network_buyers' => true]);

    // When the user access the buyer community page, the correct supplier request should appear on the list
    livewire(BuyerCommunityTable::class)
        ->dispatch('clear-communities')
        ->assertSet('community', null)
        ->assertSee($supplierRequest1->required_product)
        ->assertSee($supplierRequest2->required_product)
        ->dispatch('show-community-requests', $community->id)
        ->assertSet('communityId', $community->id)
        ->assertSee($supplierRequest1->required_product)
        ->assertDontSee($supplierRequest2->required_product);
});
