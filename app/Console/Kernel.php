<?php

namespace App\Console;

use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\CompleteProfileSellerNotification;
use App\Notifications\NewMessageNotification;
use App\Notifications\PostFirstSupplierRequestNotification;
use App\Notifications\SellerOpportunitiesNotification;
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
            $startDate = Carbon::now()->subDays(15)->startOfDay();

            User::where('type', 'buyer')
                ->where('email', 'ramirorimoldi@gmail.com')
                ->where('created_at', '<', $startDate)
                ->whereDoesntHave('supplierRequests')
                ->get()
                ->each(function ($user) {
                    $user->notify(new PostFirstSupplierRequestNotification($user->locale));
                });
        })->twiceMonthly(10, 25, '12:27');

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
            // Get all users with unread messages in their chats
            User::whereHas('chats.messages', function ($query) {
                $query->whereNull('read_at')
                    ->where('created_at', '>=', now()->subDays(1))
                    ->whereColumn('user_id', '!=', 'users.id');
            })
                ->get()
                ->each(function ($user) {
                    // Get the chats with unread messages for the current user
                    $unreadChats = $user->chats()->whereHas('messages', function ($query) use ($user) {
                        $query->whereNull('read_at')
                            ->where('user_id', '!=', $user->id);
                    })->get();

                    // Send notification for each chat with unread messages
                    foreach ($unreadChats as $chat) {
                        $user->notify(new NewMessageNotification($chat->getRecipient(), $user->locale));
                    }
                });
        })->dailyAt('9:00');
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
