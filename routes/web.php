<?php

use App\Http\Controllers\BuyerCommunityController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyVisitsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SellerSuggestionController;
use App\Http\Controllers\SupplierRequestController;
use App\Models\SupplierRequest;
use Illuminate\Support\Facades\Route;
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

Route::get('companies/{company:slug}', CompanyController::class)
    ->middleware('share.coverages')
    ->name('company.show');

Route::get('/auth/linkedin', function () {
    $clientId = env('LINKEDIN_CLIENT_ID'); // Asegúrate de que esto esté en tu archivo .env
    $redirectUri = config('app.url') . '/linkedin-access-token'; // Usar config('app.url') para construir la URL

    return redirect("https://www.linkedin.com/oauth/v2/authorization?response_type=code&client_id=$clientId&redirect_uri=$redirectUri&scope=w_organization_social%20r_organization_social");
});

Route::get('linkedin-access-token', function () {
    $code = request('code');

    if (!$code) {
        return "No se obtuvo el código de autorización.";
    }

    $clientId = env('LINKEDIN_CLIENT_ID');
    $clientSecret = env('LINKEDIN_CLIENT_SECRET');
    $redirectUri = config('app.url') . '/linkedin-access-token'; // Usar config('app.url') aquí también

    // Intercambiar el código por un token de acceso
    $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
        'grant_type' => 'authorization_code',
        'code' => $code,
        'redirect_uri' => $redirectUri,
        'client_id' => $clientId,
        'client_secret' => $clientSecret,
    ]);

    if ($response->successful()) {
        // Almacenar el token y la fecha de expiración
        $accessToken = $response->json()['access_token'];
        $expiresIn = $response->json()['expires_in'];

        DB::table('linkedin_tokens')->insert([
            'access_token' => $accessToken,
            'expires_at' => now()->addSeconds($expiresIn),
        ]);

        return "Token de acceso obtenido y almacenado exitosamente.";
    } else {
        return "Error obteniendo el token: " . $response->body();
    }
});

Route::middleware([
    'auth:sanctum', config('jetstream.auth_session'), 'verified', 'share.coverages', 'share.segments',
])->group(function () {

    Route::get('dashboard', DashboardController::class)
        ->name('dashboard');

    Route::get('/user/profile', [UserProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('supplier-requests', [SupplierRequestController::class, 'index'])
        ->name('supplier-requests.index')
        ->middleware('buyer');

    Route::get('supplier-requests/{supplierRequest}', [SupplierRequestController::class, 'show'])
        ->name('supplier-requests.show')
        ->middleware('buyer');

    Route::get('supplier-requests/{supplierRequest}/rate', [SupplierRequestController::class, 'rate'])
        ->name('supplier-requests.rate')
        ->middleware('buyer');

    Route::get('buyer-community', [BuyerCommunityController::class, 'index'])
        ->name('buyer-communities.index')
        ->middleware('buyer');

    Route::get('buyer-suggestion/{supplierRequest}', [BuyerCommunityController::class, 'createSuggestion'])
        ->name('buyer-suggestion');

    Route::get('seller-suggestion/{supplierRequest}', SellerSuggestionController::class)
        ->name('seller-suggestion');

    //    Route::get('company-visits', CompanyVisitsController::class)
    //        ->name('company-visits.index')
    //        ->middleware('seller');

    Route::get('chat', [ChatController::class, 'index'])
        ->name('chat.index');

    Route::get('chat/open/{user}', [ChatController::class, 'open'])
        ->name('chat.open');
});

Route::get('finalize-request/{id}', function ($id) {
    $supplierRequest = App\Models\SupplierRequest::whereRaw('MD5(CONCAT(id, "bops")) = ?', [$id])->firstOrFail();
    $supplierRequest->finalize();

    return view('finalize-request');
})->name('finalize-request');

Route::get('stop-notification/{type}/{id}', function ($type, $id) {
    $model = App\Models\User::whereRaw('MD5(CONCAT(id, "bops")) = ?', [$id])->first();

    if (! $model) {
        $model = App\Models\RequestSuggestion::whereRaw('MD5(CONCAT(id, "bops")) = ?', [$id])->firstOrFail();
    }

    $model->stopNotifications()->create(['notification_type' => $type]);

    return view('stop-notification');
})->name('stop-notification');
