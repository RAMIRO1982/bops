<?php

namespace App\Http\Controllers;

class SellerOpportunityController extends Controller
{
    public function __invoke()
    {
        return view('seller_opportunity.index');
    }
}
