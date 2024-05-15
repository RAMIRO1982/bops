<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SupplierRequestController;
use App\Http\Controllers\BuyerCommunityController;
use App\Http\Controllers\SellerOpportunityController;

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

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware([
    'auth:sanctum', config('jetstream.auth_session'), 'verified'
])->group(function () {

    Route::get('companies/{company}', [CompanyController::class, 'show'])
        ->name('company.show');

    Route::get('supplier-requests', [SupplierRequestController::class, 'index'])
        ->name('supplier-requests.index');

    Route::get('buyer-community', [BuyerCommunityController::class, 'index'])
        ->name('buyer-communities.index');

    Route::get('seller-opportunities', [SellerOpportunityController::class, 'index'])
        ->name('seller-opportunities.index');
});
