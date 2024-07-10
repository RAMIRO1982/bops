<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SupplierRequestController;
use App\Http\Controllers\BuyerCommunityController;
use App\Http\Controllers\SellerOpportunityController;
use Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController;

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

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/supplier_solutions', function () {
    return view('supplier_solutions');
})->name('supplier_solutions');

Route::get('/client_solutions', function () {
    return view('client_solutions');
})->name('client_solutions');

Route::middleware([
    'auth:sanctum', config('jetstream.auth_session'), 'verified'
])->group(function () {

    Route::get('dashboard', DashboardController::class)
        ->name('dashboard')
        ->middleware('share.coverages');

    Route::get('/user/profile', [UserProfileController::class, 'show'])
        ->name('profile.show')
        ->middleware('share.coverages');

    Route::get('companies/{company:slug}', CompanyController::class)
        ->name('company.show')
        ->middleware('share.coverages');

    Route::get('supplier-requests', SupplierRequestController::class)
        ->name('supplier-requests.index')
        ->middleware('buyer', 'share.coverages');

    Route::get('buyer-community', BuyerCommunityController::class)
        ->name('buyer-communities.index')
        ->middleware('buyer', 'share.coverages');

    Route::get('seller-opportunities', SellerOpportunityController::class)
        ->name('seller-opportunities.index')
        ->middleware('seller');

    Route::get('chat',  [\App\Http\Controllers\ChatController::class, 'index'])
        ->name('chat.index')
        ->middleware('share.coverages');

    Route::get('chat/open/{user}', [\App\Http\Controllers\ChatController::class, 'open'])
        ->name('chat.open')
        ->middleware('share.coverages');
});
