<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            $company = auth()->user()->company;
            $registrationReminder = $company->showRegistrationReminder();
            $showRegistrationForm = $company->showRegistrationForm();
        }
        return view('home', [
            'company' => $company ?? null,
            'registrationReminder' => $registrationReminder ?? null,
            'showRegistrationForm' => $showRegistrationForm ?? null,
        ]);
    }
}
