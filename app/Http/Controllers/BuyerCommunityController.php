<?php

namespace App\Http\Controllers;

use App\Models\Coverage;
use App\Models\Segment;
use App\Models\SupplierRequest;
use Illuminate\Http\Request;

class BuyerCommunityController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('buyer_community.index');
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
