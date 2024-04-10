<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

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

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('companies/{company}', [\App\Http\Controllers\CompanyController::class, 'show'])
    ->name('company.show');

Route::get('supplier-requests', [\App\Http\Controllers\SupplierRequestController::class, 'index'])
    ->name('supplier-requests.index');

Route::get('buyer-community', [\App\Http\Controllers\BuyerCommunityController::class, 'index'])
    ->name('buyer-communities.index');

Route::get('seller-opportunities', [\App\Http\Controllers\SellerOpportunityController::class, 'index'])
    ->name('seller-opportunities.index');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
