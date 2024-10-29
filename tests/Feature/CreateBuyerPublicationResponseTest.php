<?php
use Livewire\Volt\Volt;
use App\Models\BuyerPublication;
use App\Models\User;

use function Pest\Laravel\actingAs;
beforeEach(function () {
    $this->buyer = User::factory()->buyer()->create();
    actingAs($this->buyer);

    $this->buyerPublication = BuyerPublication::factory()->create();
    $this->publicationResponses = BuyerPublication::factory(3)->create([
        'buyer_publication_id' => $this->buyerPublication->id,
    ]);
});

//A buyer can see other buyer's publications
test('a buyer can see other buyer\'s publications', function () {

    Volt::test('create-buyer-publication-response')
        ->dispatch('show-publication-modal', $this->buyerPublication->id)
        ->assertSee($this->buyerPublication->user->name)
        ->assertSee($this->buyerPublication->user->company->name)
        ->assertSee($this->buyerPublication->content)
        ->assertSee($this->buyerPublication->created_at->diffForHumans())
        ->assertSee($this->publicationResponses[0]->user->name)
        ->assertSee($this->publicationResponses[0]->user->company->name)
        ->assertSee($this->publicationResponses[0]->content)
        ->assertSee($this->publicationResponses[0]->created_at->diffForHumans())
        ->assertSee($this->publicationResponses[1]->user->name)
        ->assertSee($this->publicationResponses[1]->user->company->name)
        ->assertSee($this->publicationResponses[1]->content)
        ->assertSee($this->publicationResponses[1]->created_at->diffForHumans())
        ->assertSee($this->publicationResponses[2]->user->name)
        ->assertSee($this->publicationResponses[2]->user->company->name)
        ->assertSee($this->publicationResponses[2]->content)
        ->assertSee($this->publicationResponses[2]->created_at->diffForHumans());
});

//A buyer can reply a publication
test('a buyer can reply a publication', function () {

    Volt::test('create-buyer-publication-response')
        ->dispatch('show-publication-modal', $this->buyerPublication->id)
        ->set('content', 'This is a response')
        ->call('save')
        ->assertDispatched('post-buyer-publication-response')
        ->assertDispatched('notify');


    $this->assertDatabaseHas('buyer_publications', [
        'user_id' => $this->buyer->id,
        'buyer_publication_id' => $this->buyerPublication->id,
        'content' => 'This is a response',
    ]);

});

