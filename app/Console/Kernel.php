<?php

namespace App\Console;

use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\CompleteProfileSellerNotification;
use App\Notifications\PostFirstSupplierRequestNotification;
use App\Notifications\SellerOpportunitiesNotification;
use App\Notifications\SuggestedSellerRegistrationNotification;
use App\Notifications\SuggestSellersNotification;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Get the timezone that should be used by default for scheduled events.
     */
    protected function scheduleTimezone(): \DateTimeZone|string|null
    {
        return config('app.schedule_timezone');
    }

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();

        $schedule->call(function () {
            $startDate = Carbon::now()->subDays(2)->startOfDay();
            $endDate = Carbon::now()->subDays(2)->endOfDay();

            User::where('type', 'buyer')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereDoesntHave('supplierRequests')
                ->get()
                ->each(function ($user) {
                    $user->notify(new PostFirstSupplierRequestNotification($user->locale));
                });
        })->dailyAt('9:00');

        $schedule->call(function () {
            $startDate = Carbon::now()->subDays(2)->startOfDay();
            $endDate = Carbon::now()->subDays(2)->endOfDay();

            User::where('type', 'seller')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get()
                ->each(function ($user) {
                    $user->notify(new CompleteProfileSellerNotification($user->locale));
                });
        })->dailyAt('9:00');

        $schedule->call(function () {
            $startDate = Carbon::now()->subDays(4)->startOfDay();
            $endDate = Carbon::now()->subDays(4)->endOfDay();

            User::where('type', 'buyer')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get()
                ->each(function ($user) {
                    $user->notify(new SuggestSellersNotification($user->locale));
                });
        })->dailyAt('9:00');

        $schedule->call(function () {
            $startDate = Carbon::now()->subDays(4)->startOfDay();
            $endDate = Carbon::now()->subDays(4)->endOfDay();

            User::where('type', 'seller')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get()
                ->each(function ($user) {
                    $user->notify(new SellerOpportunitiesNotification($user->locale));
                });
        })->dailyAt('9:00');

        $schedule->call(function () {
            SupplierRequest::where('state', 'active')
                ->where('closed_at', '<', now())
                ->get()
                ->each(function ($supplierRequest) {
                    $supplierRequest->update(['state' => 'finished']);
                });
        })->everyMinute();

        $schedule->call(function () {
            //            RequestSuggestion::whereNotNull('email')
            //                ->where('email', 'ramirorimoldi@gmail.com')
            //                ->get()
            //                ->each(function ($requestSuggestion) {
            //                    $requestSuggestion->notify((new SuggestedSellerRegistrationNotification($requestSuggestion))->locale('es'));
            //                });

            $requestSuggestion = RequestSuggestion::where('email', 'ramirorimoldi@gmail.com')
                ->first();

            $requestSuggestion->notify((new SuggestedSellerRegistrationNotification($requestSuggestion))->locale('es'));
        })->dailyAt('10:55');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
