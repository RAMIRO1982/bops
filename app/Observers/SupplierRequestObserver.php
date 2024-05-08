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
        $users = User::where('id', '!=', \Auth::id())
            ->whereHas('need', function ($need) {
                $need->where('type', 'seller');
            })->get();

        if($supplierRequest->related_suppliers == 1) {
            Notification::send($users, new SentSupplierRequest($supplierRequest));
        }
    }

    public function updated(SupplierRequest $supplierRequest): void
    {
    }

    public function deleting(SupplierRequest $supplierRequest): void
    {
        $supplierRequest->suggestions()->each(function ($suggestion) {
            $suggestion->delete();
        });

        $supplierRequest->segments()->detach();
        $supplierRequest->coverages()->detach();
        $supplierRequest->activities()->detach();
    }

    public function deleted(SupplierRequest $supplierRequest): void
    {
    }
}
