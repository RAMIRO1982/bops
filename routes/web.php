<?php

use App\Models\City;
use App\Models\Segment;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

//Route::get('/search-maps', function () {
//    $response = $response = Http::get('https://maps.googleapis.com/maps/api/place/findplacefromtext/json', [
//        'fields' => 'place_id',
//        'input' => 'Racing club, Avellaneda, Buenos Aires, Argentina',
//        'inputtype' => 'textquery',
//        'key' => 'AIzaSyDVb2gGYgTT8XZO58z8ApQ6MEsmB1YSzsI'
//    ]);
//
//    //jsontoarray
//    $response = json_decode($response->body(), true);
//    $place_id = $response['candidates'][0]['place_id'];
//
//    $response = $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
//        'place_id' => $place_id,
//        'key' => 'AIzaSyDVb2gGYgTT8XZO58z8ApQ6MEsmB1YSzsI'
//    ]);
//
//    dd($response->body());
//});

Route::get('/', function () {
    return view('home', [
        'services' => Service::with('segments')
            ->has('segments.companies')
            ->orderBy('name')
            ->get(),
        'certifications' => \App\Models\Certification::all()
            ->sortBy('name'),
        'employees' => \App\Models\Employee::all(),
        'locations' => City::has('locatedCompanies')->get()->sortBy('name'),
        'payments' => \App\Models\Payment::has('companies')->get()->sortBy('detail'),
        'experiences' => \App\Models\Experience::all()->sortBy('detail')
    ]);
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
