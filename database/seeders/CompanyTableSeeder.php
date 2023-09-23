<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Payment;
use App\Models\Segment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::factory()->count(10)->create();
        $certifications = Certification::factory()->count(3)->create();
        $cities = City::factory()->count(3)->create();
        $continents = Continent::factory()->count(3)->create();
        $countries = Country::factory()->count(3)->create();
        $segments = Segment::factory()->count(3)->create();
        $payments = Payment::factory()->count(3)->create();

        $companies->each(function ($company) use ($certifications) {
            $company->certifications()->attach($certifications[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($cities) {
            $company->cities()->attach($cities[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($countries) {
            $company->countries()->attach($countries[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($continents) {
            $company->continents()->attach($continents[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($cities) {
            $company->locations()->attach($cities[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($segments) {
            $company->segments()->attach($segments[random_int(0, 2)]);
        });

        $companies->each(function ($company) use ($payments) {
            $company->payments()->attach($payments[random_int(0, 2)]);
        });
    }
}
