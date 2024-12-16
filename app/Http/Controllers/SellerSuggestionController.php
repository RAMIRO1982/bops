<?php

namespace App\Http\Controllers;

use App\Models\SupplierRequest;

class SellerSuggestionController extends Controller
{
    public function __invoke(SupplierRequest $supplierRequest)
    {
        if (auth()->user()->isBuyer()) {
            return redirect()->route('buyer-suggestion', $supplierRequest);
        }

        return view('seller_suggestion', [
            'supplierRequest' => $supplierRequest,
        ]);
    }
}
