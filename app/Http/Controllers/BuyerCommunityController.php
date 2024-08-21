<?php

namespace App\Http\Controllers;

class BuyerCommunityController extends Controller
{
    public function __invoke()
    {
        return view('buyer_community.index');
    }
}
