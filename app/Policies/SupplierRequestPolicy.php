<?php

namespace App\Policies;

use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SupplierRequestPolicy
{
    use HandlesAuthorization;

    public function create(User $user): bool
    {
        return $user->isBuyer();
    }

    public function update(User $user, SupplierRequest $supplierRequest): bool
    {
        return $supplierRequest->user_id === $user->id || in_array($user->email, ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com']);
    }

    public function apply(User $seller, SupplierRequest $supplierRequest): bool
    {
        return ! RequestSuggestion::whereHas('supplierRequest', function ($query) use ($supplierRequest) {
            $query->where('id', $supplierRequest->id)
                ->where('state', 'active');
        })
            ->where('user_id', $seller->id)
            ->exists();
    }

    public function view(User $user, SupplierRequest $supplierRequest): bool
    {
        return $supplierRequest->user_id === $user->id;
    }

    public function rate(User $user, SupplierRequest $supplierRequest): bool
    {
        return $supplierRequest->user_id === $user->id;
    }
}
