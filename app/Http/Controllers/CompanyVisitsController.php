<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;

class CompanyVisitsController extends Controller
{
    public function __invoke()
    {
        $visitors = User::with(['company' => ['segments']])
            ->whereHas('visitors', function ($query) {
                $query->where('company_id', auth()->user()->company_id);
            })->paginate(10);

        return view('company-visits', compact('visitors'));
    }
}
