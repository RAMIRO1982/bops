<?php

use App\Models\BuyerPublication;

test('when a buyer publication is created, a buyer post is created', function () {
    // Given a buyer publication
    $buyerPublication = BuyerPublication::factory()->create();

    // Then a buyer post should be created
    $this->assertDatabaseHas('buyer_posts', [
        'postable_id' => $buyerPublication->id,
        'postable_type' => BuyerPublication::class,
    ]);
});


test('when a BuyerPublication is deleted, a BuyerPost is also deleted', function () {
    // Given a buyer publication
    $buyerPublication = BuyerPublication::factory()->create();

    $buyerPublicationResponse = BuyerPublication::factory()->create([
        'buyer_publication_id' => $buyerPublication->id,
    ]);

    // When the buyer publication is deleted
    $buyerPublication->delete();

    // Then the buyer post should be deleted
    $this->assertDatabaseMissing('buyer_posts', [
        'postable_id' => $buyerPublication->id,
        'postable_type' => BuyerPublication::class,
    ]);
});



