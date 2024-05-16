<?php

namespace App\Http\Controllers;

class SupplierRequestController extends Controller
{
    public function __invoke()
    {
        return view('supplier_request.index');
    }
}
