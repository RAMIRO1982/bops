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
        $notification = Notification::locale(config('app.lang.default'));

        if($supplierRequest->related_suppliers == 1) {

            $users = User::where('id', '!=', \Auth::id())
                ->whereHas('need', function ($need) {
                    $need->where('type', 'seller');
                })
                ->whereIn('email', ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com'])
                ->get();

            $notification->send($users, new SentSupplierRequest($supplierRequest));
        }

        if($supplierRequest->network_buyers == 1) {

            $users = User::where('id', '!=', \Auth::id())
                ->whereHas('need', function ($need) {
                    $need->where('type', 'buyer');
                })
                ->whereIn('email', ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com'])
                ->get();

            $notification->send($users, new SentSupplierRequest($supplierRequest));
        }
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
