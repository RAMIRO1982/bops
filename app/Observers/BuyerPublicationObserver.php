<?php

namespace App\Observers;

use App\Models\BuyerPost;
use App\Models\BuyerPublication;

class BuyerPublicationObserver
{
    public function created(BuyerPublication $buyerPublication): void
    {
        BuyerPost::create([
            'postable_id' => $buyerPublication->id,
            'postable_type' => BuyerPublication::class,
        ]);
    }

    public function deleting(BuyerPublication $buyerPublication): void
    {
        $buyerPublication->responses->each->delete();

        BuyerPost::where('postable_id', $buyerPublication->id)
            ->where('postable_type', BuyerPublication::class)
            ->delete();
    }
}
