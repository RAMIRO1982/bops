<?php

use App\Models\Community;
use App\Models\User;
use Livewire\Volt\Volt;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->community = Community::factory()->create();
    $this->generalUsers = User::factory(3)->create();

    $this->communityUsers = User::factory(3)->create(['community_id' => $this->community->id]);
    $this->buyer = User::factory()->buyer()->create();
    actingAs($this->buyer);
});

// when the user click on the members link, the user should see the members list
test('A buyer should see the members list when clicking on the members link', function () {

    Volt::test('community-members')
        ->call('showCommunityMembers')
        ->assertSee(__('Community').': '.__('The entire BOPS community'))
        ->assertSee('7 '.__('Members'))
        ->set('showModal', false);

    Volt::test('community-members')
        ->dispatch('show-community-requests', $this->community->id)
        ->call('showCommunityMembers')
        ->assertSee(__('Community').': '.$this->community->name)
        ->assertSee('3 '.__('Members'))
        ->assertSee($this->communityUsers->first()->name)
        ->assertSee($this->communityUsers->last()->name)
        ->assertDontSee($this->generalUsers->first()->name)
        ->assertDontSee($this->generalUsers->last()->name);
});

test('A buyer should see the title "Requests in your interest categories" when clicking on the "Requests in your interest categories" link', function () {
    Volt::test('community-members')
        ->dispatch('show-request-in-my-interest')
        ->assertSee(__('Requests in your interest categories'));
});

test('A buyer should see the title "Publications in your business sector" when clicking on the "Publications in your business sector" link', function () {
    Volt::test('community-members')
        ->dispatch('show-companies-in-my-industry')
        ->assertSee(__('Publications in your business sector'));
});
