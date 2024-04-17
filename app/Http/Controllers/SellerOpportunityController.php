<?php

namespace App\Http\Controllers;

use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use Illuminate\Http\Request;

class SellerOpportunityController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $segments = Segment::orderBy('name')->get();
        $coverages = Coverage::getAllSortedForFilter();
        $supplierRequests = SupplierRequest::with('user', 'coverages', 'activities', 'segments')->orderBy('created_at', 'desc')->get();

        return view('seller_opportunity.index', compact('supplierRequests', 'segments', 'coverages'));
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
