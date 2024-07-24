<?php

namespace App\Http\Controllers;

use App\Models\SupplierRequest;

class SupplierRequestController extends Controller
{
    public function __invoke()
    {
        if(SupplierRequest::where('user_id', auth()->id())->count() !== 0) {
            return view('supplier_request.presentation');
        }

        return view('supplier_request.index');
    }
}
