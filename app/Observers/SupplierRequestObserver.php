<?php

namespace App\Observers;

use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\SentSupplierRequest;
use Illuminate\Support\Facades\Notification;

class SupplierRequestObserver
{
    public function created(SupplierRequest $supplierRequest): void
    {
        $notification = Notification::locale($supplierRequest->user->locale);

        if ($supplierRequest->related_suppliers == 1) {

            $users = User::where('id', '!=', \Auth::id())
                ->whereHas('need', function ($need) {
                    $need->where('type', 'seller');
                })
                ->whereHas('company.segments', function ($segment) use ($supplierRequest) {
                    $segment->whereIn('segment_id', $supplierRequest->segments->pluck('id'));
                })
                ->get();

            $notification->send($users, new SentSupplierRequest($supplierRequest));
        }

        if ($supplierRequest->network_buyers == 1) {

            $users = User::where('id', '!=', \Auth::id())
                ->whereHas('need', function ($need) {
                    $need->where('type', 'buyer');
                })
                ->whereHas('purchasingSegments', function ($segment) use ($supplierRequest) {
                    $segment->whereIn('segment_id', $supplierRequest->segments->pluck('id'));
                })
                ->get();

            $notification->send($users, new SentSupplierRequest($supplierRequest));
        }

        $buyerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
            ->destinationUrl(route('buyer-communities.index') . '?request_numbers[0]=' . $supplierRequest->id)
            ->make();

        $supplierRequest->update(['buyer_community_short_url_id' => $buyerCommunityShortURL->id]);

        $sellerCommunityShortURL = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
            ->destinationUrl(route('seller-opportunities.index') . '?request_numbers[0]=' . $supplierRequest->id)
            ->make();

        $supplierRequest->update(['seller_community_short_url_id' => $sellerCommunityShortURL->id]);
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
    }

    public function deleted(SupplierRequest $supplierRequest): void
    {
    }
}
