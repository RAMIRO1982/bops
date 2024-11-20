<?php

namespace App\Http\Controllers;

use App\Models\SupplierRequest;

class SellerSuggestionController extends Controller
{
    public function __invoke(SupplierRequest $supplierRequest)
    {
        return view('seller_suggestion', [
            'supplierRequest' => $supplierRequest,
        ]);
    }
}
