<?php

namespace App\Policies;

use App\Models\RequestSuggestion;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\SupplierRequest;

class SupplierRequestPolicy
{
    use HandlesAuthorization;

    public function apply(User $seller, SupplierRequest $supplierRequest): bool
    {
        return ! RequestSuggestion::where('supplier_request_id', $supplierRequest->id)
            ->where('user_id', $seller->id)
            ->exists();
    }
}
