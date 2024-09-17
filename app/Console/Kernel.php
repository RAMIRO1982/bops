<?php

namespace App\Console;

use App\Models\User;
use App\Notifications\CompleteProfileSellerNotification;
use App\Notifications\PostFirstSupplierRequestNotification;
use App\Notifications\SellerOpportunitiesNotification;
use App\Notifications\SuggestSellersNotification;
use App\Notifications\WelcomeBuyerNotification;
use App\Notifications\WelcomeSellerNotification;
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

//        $schedule->call(function () {
//            $startDate = Carbon::now()->subDays(4)->startOfDay();
//            $endDate = Carbon::now()->subDays(4)->endOfDay();
//
//            User::where('type', 'seller')
//                ->whereBetween('created_at', [$startDate, $endDate])
//                ->get()
//                ->each(function ($user) {
//                    $user->notify(new SellerOpportunitiesNotification($user->locale));
//                });
//        })->dailyAt('9:00');

        $schedule->call(function () {
            $startDate = Carbon::now()->subDays(4)->startOfDay();

            User::where('type', 'seller')
                ->where('created_at', '<', $startDate)
                ->get()
                ->each(function ($user) {
                    $user->notify(new SellerOpportunitiesNotification($user->locale));
                });
        })->dailyAt('10:25');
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
