<?php

namespace App\Http\Controllers;

use App\Models\SupplierRequest;

class BuyerCommunityController extends Controller
{
    public function index()
    {
        return view('buyer_community.index');
    }

    public function createSuggestion(SupplierRequest $supplierRequest)
    {
        if (auth()->user()->isSeller()) {
            return redirect()->route('seller-suggestion', $supplierRequest);
        }

        return view('buyer_community.create_suggestion', [
            'supplierRequest' => $supplierRequest,
        ]);
    }
}
