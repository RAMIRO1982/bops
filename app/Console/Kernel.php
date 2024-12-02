<?php

namespace App\Console;

use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\CompleteProfileSellerNotification;
use App\Notifications\NewMessageNotification;
use App\Notifications\PostFirstSupplierRequestNotification;
use App\Notifications\SellerOpportunitiesNotification;
use App\Notifications\SentSupplierRequest;
use App\Notifications\SuggestSellersNotification;
use App\Notifications\SupplierRequestSellerNotification;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Notification;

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
            SupplierRequest::with('user', 'segments')
                ->where('state', 'active')
                ->where('related_suppliers', true)
                ->where('created_at', '>', now()->subDay()->startOfDay())
                ->get()
                ->each(function ($supplierRequest) {
                    User::where('id', '!=', $supplierRequest->user_id)
                        ->where('type', 'seller')
                        ->where('company_id', '!=', $supplierRequest->user->company_id)
                        ->whereHas('company.segments', function ($segment) use ($supplierRequest) {
                            $segment->whereIn('segments.id', $supplierRequest->segments->pluck('id'));
                        })
                        ->whereDoesntHave('stopNotifications', function ($query) {
                            $query->where('notification_type', 'supplier-request-seller-notification');
                        })
                        ->get()
                        ->each(function ($seller) use ($supplierRequest) {
                            $seller->notify(new SupplierRequestSellerNotification($supplierRequest, $seller->locale));
                        });
                });
        })->dailyAt('9:00');

        //        $schedule->call(function () {
        //            SupplierRequest::with('user', 'segments')
        //                ->where('state', 'active')
        //                ->where('network_buyers', true)
        //                ->where('created_at', '>', now()->subDay()->startOfDay())
        //                ->get()
        //                ->each(function ($supplierRequest) {
        //                    User::where('id', '!=', $supplierRequest->user_id)
        //                        ->where('type', 'buyer')
        //                        ->where(function ($query) use ($supplierRequest) {
        //                            $query->whereHas('purchasingSegments', function ($segment) use ($supplierRequest) {
        //                                    $segment->whereIn('segments.id', $supplierRequest->segments->pluck('id'));
        //                                })
        //                                ->orWhereHas('community.segments', function ($segment) use ($supplierRequest) {
        //                                    $segment->whereIn('segments.id', $supplierRequest->segments->pluck('id'));
        //                                });
        //                        })
        //                        ->get()
        //                        ->each(function ($seller) use ($supplierRequest) {
        //                            $seller->notify(new SentSupplierRequest($supplierRequest, $seller->locale));
        //                        });
        //                });
        //        })->everyMinute();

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
