<?php

namespace App\Http\Controllers;

use App\Models\User;

class BuyerCommunityController extends Controller
{
    public function __invoke()
    {
        return view('buyer_community.index');
    }
}
