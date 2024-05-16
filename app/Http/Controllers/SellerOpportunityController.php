<?php

namespace App\Http\Controllers;

use Butschster\Head\Facades\Meta;

class SellerOpportunityController extends Controller
{
    public function __invoke()
    {
        Meta::prependTitle(__('Recommended opportunities'));
        return view('seller_opportunity.index');
    }
}
