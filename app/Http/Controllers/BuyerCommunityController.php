<?php

namespace App\Http\Controllers;

use App\Models\User;

class BuyerCommunityController extends Controller
{
    public function __invoke()
    {
        $community = auth()->user()->community;

        $communityMembers = User::when($community, function ($query) use ($community) {
            $query->where('community_id', $community->id);
        })->count();

        $communityName = $community ? $community->name : 'The entire BOPS community';

        return view('buyer_community.index', compact('communityName', 'communityMembers'));
    }
}
