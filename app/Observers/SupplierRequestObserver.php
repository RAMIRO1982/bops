<?php

namespace App\Observers;

use App\Models\BuyerPost;
use App\Models\SupplierRequest;

class SupplierRequestObserver
{
    public function created(SupplierRequest $supplierRequest): void
    {
        $buyerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
            ->destinationUrl(route('buyer-communities.index') . '?request_numbers[0]=' . $supplierRequest->id)
            ->make();

        $supplierRequest->update(['buyer_community_short_url_id' => $buyerCommunityShortURL->id]);

        $sellerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
            ->destinationUrl(route('seller-opportunities.index') . '?request_numbers[0]=' . $supplierRequest->id)
            ->make();

        $supplierRequest->update(['seller_community_short_url_id' => $sellerCommunityShortURL->id]);

        $supplierRequest->update(['closed_at' => $supplierRequest->created_at->addDays(15)]);

        BuyerPost::create([
            'postable_id' => $supplierRequest->id,
            'postable_type' => SupplierRequest::class,
        ]);
    }

    public function updated(SupplierRequest $supplierRequest): void
    {
    }

    public function deleting(SupplierRequest $supplierRequest): void
    {
        $supplierRequest->suggestions->each->delete();
        $supplierRequest->segments()->detach();
        $supplierRequest->coverages()->detach();
        $supplierRequest->activities()->detach();
        BuyerPost::where('postable_id', $supplierRequest->id)
            ->where('postable_type', SupplierRequest::class)
            ->delete();
    }

    public function deleted(SupplierRequest $supplierRequest): void
    {
    }
}
