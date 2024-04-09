<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupplierRequestController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth', 'buyer']);
    }

    public function index()
    {
        return view('supplier_request.index');
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
    }

    public function update(Request $request, $id)
    {
    }

    public function destroy($id)
    {
    }
}
