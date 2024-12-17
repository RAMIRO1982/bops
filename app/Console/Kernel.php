<?php

namespace App\Console;

use App\Jobs\PostToLinkedInJob;
use App\Models\RequestSuggestion;
use App\Models\SupplierRequest;
use App\Models\User;
use App\Notifications\CompleteProfileSellerNotification;
use App\Notifications\NewMessageNotification;
use App\Notifications\PostFirstSupplierRequestNotification;
use App\Notifications\RateSupplierRequestNotification;
use App\Notifications\SellerOpportunitiesNotification;
use App\Notifications\SentSupplierRequest;
use App\Notifications\SuggestSellersNotification;
use App\Notifications\SupplierRequestsByIndustrySellerNotification;
use App\Notifications\SupplierRequestSellerNotification;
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

        //        $schedule->job(new PostToLinkedInJob)->dailyAt('14:34');
        $schedule->call(function () {

            $tokenData = \DB::table('linkedin_tokens')->first();

            if (! $tokenData || now()->greaterThan($tokenData->expires_at)) {
                \Log::error('No se encontró un token de LinkedIn válido.');

                return;
            }

            $supplierRequest = SupplierRequest::with('coverages.coverageable', 'activities', 'segments')
                ->whereDoesntHave('user', function ($user) {
                    $user->isBops();
                })
                ->where('state', 'active')
                ->orderBy('closed_at', 'asc')
                ->first();

            if ($supplierRequest) {

                $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
                    'author' => 'urn:li:organization:'.config('linkedin.company_id'),
                    'lifecycleState' => 'PUBLISHED',
                    'specificContent' => [
                        'com.linkedin.ugc.ShareContent' => [
                            'shareCommentary' => [
                                'text' => $supplierRequest->getLinkedInMessage(),
                            ],
                            'shareMediaCategory' => 'NONE',
                        ],
                    ],
                    'visibility' => [
                        'com.linkedin.ugc.MemberNetworkVisibility' => 'PUBLIC',
                    ],
                ]);

                if ($response->failed()) {
                    \Log::error('Error al publicar en LinkedIn: '.$response->body());
                }
            }

        })->dailyAt('5:50');

        $schedule->call(function () {

            $tokenData = \DB::table('linkedin_tokens')->first();

            if (! $tokenData || now()->greaterThan($tokenData->expires_at)) {
                \Log::error('No se encontró un token de LinkedIn válido.');

                return;
            }

            $supplierRequests = SupplierRequest::whereDoesntHave('user', function ($user) {
                $user->isBops();
            })
                ->where('state', 'active')
                ->orderBy('closed_at', 'asc')
                ->take(2)
                ->get();

            if ($supplierRequests->count() == 2) {

                $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
                    'author' => 'urn:li:organization:'.config('linkedin.company_id'),
                    'lifecycleState' => 'PUBLISHED',
                    'specificContent' => [
                        'com.linkedin.ugc.ShareContent' => [
                            'shareCommentary' => [
                                'text' => $supplierRequests[1]->getLinkedInMessage(),
                            ],
                            'shareMediaCategory' => 'NONE',
                        ],
                    ],
                    'visibility' => [
                        'com.linkedin.ugc.MemberNetworkVisibility' => 'PUBLIC',
                    ],
                ]);

                if ($response->failed()) {
                    \Log::error('Error al publicar en LinkedIn: '.$response->body());
                }
            }

        })->dailyAt('5:51');

        $schedule->call(function () {

            $tokenData = \DB::table('linkedin_tokens')->first();

            if (! $tokenData || now()->greaterThan($tokenData->expires_at)) {
                \Log::error('No se encontró un token de LinkedIn válido.');

                return;
            }

            $supplierRequests = SupplierRequest::whereDoesntHave('user', function ($user) {
                $user->isBops();
            })
                ->where('state', 'active')
                ->orderBy('closed_at', 'asc')
                ->take(3)
                ->get();

            if ($supplierRequests->count() == 3) {

                $response = \Http::withToken($tokenData->access_token)->post('https://api.linkedin.com/v2/ugcPosts', [
                    'author' => 'urn:li:organization:'.config('linkedin.company_id'),
                    'lifecycleState' => 'PUBLISHED',
                    'specificContent' => [
                        'com.linkedin.ugc.ShareContent' => [
                            'shareCommentary' => [
                                'text' => $supplierRequests[3]->getLinkedInMessage(),
                            ],
                            'shareMediaCategory' => 'NONE',
                        ],
                    ],
                    'visibility' => [
                        'com.linkedin.ugc.MemberNetworkVisibility' => 'PUBLIC',
                    ],
                ]);

                if ($response->failed()) {
                    \Log::error('Error al publicar en LinkedIn: '.$response->body());
                }
            }

        })->dailyAt('5:52');

        /************************************************************************
         * TUESDAY BETWEEN 10:00 TO 10:30 - BUYERS
         ************************************************************************/

        // Send notifications to buyers to post their first supplier request
        $schedule->call(function () {

            $startDate = now()->subDays(7)->startOfDay();

            User::where('type', 'buyer')
                ->where('created_at', '>', $startDate)
                ->whereDoesntHave('supplierRequests')
                ->get()
                ->each(function ($user) {
                    $user->notify(new PostFirstSupplierRequestNotification($user->locale));
                });
        })->weeklyOn(2, '10:00');

        //Send notifications to buyers who have completed supplier requests for rate. It must have closed more than 45 days ago
        $schedule->call(function () {
            SupplierRequest::with('user')
                ->where('state', 'finished')
                ->where('rated', false)
                ->where('closed_at', '<', now()->subDays(45))
                ->whereDoesntHave('user', function ($query) {
                    $query->isBops();
                })
                ->whereDoesntHave('user.stopNotifications', function ($query) {
                    $query->where('notification_type', 'rate-supplier-request');
                })
                ->get()
                ->each(function ($supplierRequest) {
                    $supplierRequest->user->notify(new RateSupplierRequestNotification($supplierRequest, $supplierRequest->user->locale));
                });
        })->weeklyOn(2, '10:30')->when(function () {
            return now()->firstOfMonth()->isTuesday();
        });

        /************************************************************************
         * TUESDAY BETWEEN 10:00 TO 10:30 - SELLERS
         ************************************************************************/

        // Send notifications to sellers 2 days after registration to complete their profile
        $schedule->call(function () {

            $startDate = now()->subDays(7)->startOfDay();

            User::where('type', 'seller')
                ->where('created_at', '>', $startDate)
                ->get()
                ->each(function ($user) {
                    $user->notify(new CompleteProfileSellerNotification($user->locale));
                });
        })->weeklyOn(2, '10:00');

        // Send notifications to sellers with supplier requests that match their industries
        $schedule->call(function () {
            User::where('type', 'seller')
                ->whereDoesntHave('stopNotifications', function ($query) {
                    $query->where('notification_type', 'supplier-requests-by-industry-seller-notification');
                })
                ->get()
                ->each(function ($seller) {

                    $supplierRequests = SupplierRequest::whereHas('segments', function ($segment) use ($seller) {
                        $segment->whereIn('segments.industry_id', $seller->company->segments->pluck('industry_id'));
                    })
                        ->whereDoesntHave('user', function ($user) use ($seller) {
                            $user->where('company_id', $seller->company_id)
                                ->orWhere(function ($query) {
                                    $query->isBops();
                                });
                        })
                        ->where('state', 'active')
                        ->where('related_suppliers', true)
                        ->get();

                    if ($supplierRequests->count() > 0) {
                        $seller->notify(new SupplierRequestsByIndustrySellerNotification($supplierRequests, $seller->locale));
                    }
                });
        })->weeklyOn(2, '10:30');

        // Send notifications to not registered sellers with request suggestions that match their industries
        $schedule->call(function () {
            RequestSuggestion::with('supplierRequest.segments')
                ->whereDoesntHave('stopNotifications', function ($query) {
                    $query->where('notification_type', 'supplier-requests-by-industry-seller-notification');
                })
                ->whereHas('company', function ($company) {
                    $company->whereNull('user_id');
                })
                ->whereHas('supplierRequest.segments')
                ->whereNotNull('email')
                ->get()
                ->each(function ($requestSuggestion) {

                    $supplierRequests = SupplierRequest::whereHas('segments', function ($segment) use ($requestSuggestion) {
                        $segment->whereIn('segments.industry_id', $requestSuggestion->supplierRequest->segments->pluck('industry_id'));
                    })
                        ->where('state', 'active')
                        ->where('related_suppliers', true)
                        ->whereDoesntHave('user', function ($query) {
                            $query->isBops();
                        })
                        ->get();

                    if ($supplierRequests->count() > 0) {
                        $requestSuggestion->notify(new SupplierRequestsByIndustrySellerNotification($supplierRequests, 'es'));
                    }
                });
        })->weeklyOn(2, '10:30');

        /************************************************************************
         * THURSDAY BETWEEN 10:00 TO 10:30 - BUYERS
         ************************************************************************/

        // Send notifications to buyers to advise them to suggest suppliers
        $schedule->call(function () {

            $startDate = now()->subDays(7)->startOfDay();

            User::where('type', 'buyer')
                ->where('created_at', '>', $startDate)
                ->get()
                ->each(function ($user) {
                    $user->notify(new SuggestSellersNotification($user->locale));
                });
        })->weeklyOn(4, '10:00');

        /************************************************************************
         * THURSDAY BETWEEN 10:00 TO 10:30 - SELLERS
         ************************************************************************/

        // Send notifications to sellers to advise them to explore sales opportunities
        $schedule->call(function () {

            $startDate = now()->subDays(7)->startOfDay();

            User::where('type', 'seller')
                ->where('created_at', '>', $startDate)
                ->get()
                ->each(function ($user) {
                    $user->notify(new SellerOpportunitiesNotification($user->locale));
                });
        })->weeklyOn(4, '10:00');

        /************************************************************************
         * DAILY AT 11:00 - BUYERS
         ************************************************************************/

        // Send notifications to buyers with supplier requests that match their segments of interest
        $schedule->call(function () {

            SupplierRequest::with('user', 'segments')
                ->where('state', 'active')
                ->where('network_buyers', true)
                ->where('created_at', '>', now()->subDay()->startOfDay())
                ->whereDoesntHave('user', function ($query) {
                    $query->isBops();
                })
                ->get()
                ->each(function ($supplierRequest) {
                    User::where('id', '!=', $supplierRequest->user_id)
                        ->where('type', 'buyer')
                        ->whereHas('purchasingSegments', function ($segment) use ($supplierRequest) {
                            $segment->whereIn('segment_id', $supplierRequest->segments->pluck('id'));
                        })
                        ->whereDoesntHave('stopNotifications', function ($query) {
                            $query->where('notification_type', 'sent-supplier-request');
                        })
                        ->get()
                        ->each(function ($buyer) use ($supplierRequest) {
                            $buyer->notify(new SentSupplierRequest($supplierRequest, $buyer->locale));
                        });
                });
        })->dailyAt('11:00');

        /************************************************************************
         * DAILY AT 11:00 - SELLERS
         ************************************************************************/

        // Send notifications to sellers with supplier requests that match their segments
        $schedule->call(function () {
            SupplierRequest::with('user', 'segments')
                ->where('state', 'active')
                ->where('related_suppliers', true)
                ->where('created_at', '>', now()->subDay()->startOfDay())
                ->whereDoesntHave('user', function ($query) {
                    $query->isBops();
                })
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
        })->dailyAt('11:00');

        /************************************************************************
         * DAILY AT 11:30 - BUYERS & SELLERS
         ************************************************************************/

        // Send notifications to users with unread messages in their chats
        $schedule->call(function () {
            User::whereHas('chats.messages', function ($query) {
                $query->whereNull('read_at')
                    ->where('created_at', '>=', now()->subDays(1))
                    ->whereColumn('user_id', '!=', 'users.id');
            })
                ->whereDoesntHave('stopNotifications', function ($query) {
                    $query->where('notification_type', 'unread-messages');
                })
                ->get()
                ->each(function ($user) {
                    // Get the chats with unread messages for the current user
                    $user->chats()
                        ->whereHas('messages', function ($query) use ($user) {
                            $query->whereNull('read_at')
                                ->where('user_id', '!=', $user->id);
                        })
                        ->get()
                        ->each(function ($chat) use ($user) {
                            $sender = $chat->users()->where('user_id', '!=', $user->id)->first();
                            $user->notify(new NewMessageNotification($sender, $user->locale));
                        });
                });
        })->dailyAt('11:30');

        /************************************************************************/

        //        $schedule->call(function () {
        //            Company::with('user')
        //                ->whereHas('visitors')
        //                ->get()
        //                ->each(function ($company) {
        //                    $userAdmin = $company->user;
        //                    $userAdmin->notify(new CompanyProfileSeenSellerNotification($userAdmin->locale));
        //                });
        //        })->everyMinute();

        // Close supplier requests that have expired
        $schedule->call(function () {
            SupplierRequest::where('state', 'active')
                ->where('closed_at', '<', now())
                ->get()
                ->each(function ($supplierRequest) {
                    $supplierRequest->update(['state' => 'finished']);
                });
        })->everyMinute();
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
