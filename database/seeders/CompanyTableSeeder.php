<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\City;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Experience;
use App\Models\Keyword;
use App\Models\Payment;
use App\Models\Rating;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Experience::factory()->count(3)->create();
        Sale::factory()->count(6)->create();
        Employee::factory()->count(7)->create();

        $companies = Company::factory()->has(Rating::factory()->count(3))->count(8)->create();

        $certifications = Certification::factory()->count(4)->create();

        $companies->each(function ($company) use ($certifications) {
            $company->certifications()->attach($certifications[random_int(0, 3)]);
        });

        $continents = Continent::factory()->count(4)->create();
        $countries = Country::factory()->count(6)->create();
        $cities = City::factory()->count(11)->create();

        $companies->each(function ($company) use ($continents) {
            $company->continents()->attach($continents[random_int(0, 3)]);
        });

        $companies->each(function ($company) use ($countries) {
            $company->countries()->attach($countries[random_int(0, 5)]);
        });

        $companies->each(function ($company) use ($cities) {
            $company->cities()->attach($cities[random_int(0, 10)]);
        });

        $companies->each(function ($company) use ($cities) {
            $company->locations()->attach($cities[random_int(0, 10)]);
        });

        Service::factory()->count(3)->create();
        $segments = Segment::factory()->count(17)->create();

        $companies->each(function ($company) use ($segments) {
            $company->segments()->attach($segments[random_int(0, 16)]);
        });

        $payments = Payment::factory()->count(3)->create();

        $companies->each(function ($company) use ($payments) {
            $company->payments()->attach($payments[random_int(0, 2)]);
        });

        $keywords = Keyword::factory()->count(3)->create();

        $companies->each(function ($company) use ($keywords) {
            $company->keywords()->attach($keywords[random_int(0, 2)]);
        });

        User::create([
            'name' => 'Ramiro Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => bcrypt('password'),
        ]);
    }
}
