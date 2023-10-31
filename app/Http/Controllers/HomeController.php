<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\City;
use App\Models\Coverageable;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Payment;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'services' => Service::with('segments')->has('segments.companies')->orderBy('name')->get(),
            'certifications' => Certification::orderBy('name')->get(),
            'employees' => Employee::all(),
            'locations' => City::has('locatedCompanies')->orderBy('name')->get(),
            'payments' => Payment::has('companies')->orderBy('detail')->get(),
            'experiences' => Experience::orderBy('detail')->get(),
            'coverageables' => Coverageable::getCoverages(),
        ]);
    }
}
