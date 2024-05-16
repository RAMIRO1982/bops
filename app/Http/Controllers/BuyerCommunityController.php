<?php

namespace App\Http\Controllers;

use Butschster\Head\Facades\Meta;

class BuyerCommunityController extends Controller
{
    public function __invoke()
    {
        Meta::prependTitle(__('Buyer community'));
        return view('buyer_community.index');
    }
}
