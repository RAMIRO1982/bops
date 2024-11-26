<?php

namespace App\Http\Controllers;

use App\Models\SupplierRequest;

class SupplierRequestController extends Controller
{
    public function index()
    {
        if (SupplierRequest::where('user_id', auth()->id())->count() == 0) {
            return view('supplier_request.presentation');
        }

        return view('supplier_request.index');
    }

    public function show(SupplierRequest $supplierRequest)
    {
        $this->authorize('view', $supplierRequest);

        return view('supplier_request.show', compact('supplierRequest'));
    }
}
