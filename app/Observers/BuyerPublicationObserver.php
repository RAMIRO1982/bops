<?php

namespace App\Observers;

use App\Models\BuyerPost;
use App\Models\BuyerPublication;
use App\Notifications\BuyerPublicationResponse;
use Illuminate\Support\Facades\Notification;

class BuyerPublicationObserver
{
    public function created(BuyerPublication $buyerPublication): void
    {
        BuyerPost::create([
            'postable_id' => $buyerPublication->id,
            'postable_type' => BuyerPublication::class,
        ]);

        // if buyer_publication_id is not null, then fire an event to notify the user that created the parent publication
        if ($buyerPublication->buyer_publication_id) {
            $userToNotify = $buyerPublication->parentPublication->user;
            $userToNotify->notify((new BuyerPublicationResponse($buyerPublication))->locale($userToNotify->locale));
        }
    }

    public function deleting(BuyerPublication $buyerPublication): void
    {
        $buyerPublication->responses->each->delete();

        BuyerPost::where('postable_id', $buyerPublication->id)
            ->where('postable_type', BuyerPublication::class)
            ->delete();
    }
}
