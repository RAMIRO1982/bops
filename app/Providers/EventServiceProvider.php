<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\BuyerPublication;
use App\Models\ChatMessage;
use App\Models\City;
use App\Models\Client;
use App\Models\Company;
use App\Models\Continent;
use App\Models\Country;
use App\Models\Coverage;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Industry;
use App\Models\Keyword;
use App\Models\Position;
use App\Models\Product;
use App\Models\RequestSuggestion;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;
use App\Observers\ActivityObserver;
use App\Observers\BuyerPublicationObserver;
use App\Observers\ChatMessageObserver;
use App\Observers\CityObserver;
use App\Observers\ClientObserver;
use App\Observers\CompanyObserver;
use App\Observers\ContinentObserver;
use App\Observers\CountryObserver;
use App\Observers\CoverageObserver;
use App\Observers\DepartmentObserver;
use App\Observers\EmployeeObserver;
use App\Observers\FoundationObserver;
use App\Observers\IndustryObserver;
use App\Observers\KeywordObserver;
use App\Observers\PositionObserver;
use App\Observers\ProductObserver;
use App\Observers\RequestSuggestionObserver;
use App\Observers\SalesObserver;
use App\Observers\SegmentObserver;
use App\Observers\SupplierRequestObserver;
use App\Observers\UserObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\Rules\In;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        Activity::observe(ActivityObserver::class);
        BuyerPublication::observe(BuyerPublicationObserver::class);
        ChatMessage::observe(ChatMessageObserver::class);
        City::observe(CityObserver::class);
        Client::observe(ClientObserver::class);
        Company::observe(CompanyObserver::class);
        Country::observe(CountryObserver::class);
        Continent::observe(ContinentObserver::class);
        Coverage::observe(CoverageObserver::class);
        Department::observe(DepartmentObserver::class);
        Employee::observe(EmployeeObserver::class);
        Foundation::observe(FoundationObserver::class);
        Industry::observe(IndustryObserver::class);
        Keyword::observe(KeywordObserver::class);
        Position::observe(PositionObserver::class);
        Product::observe(ProductObserver::class);
        RequestSuggestion::observe(RequestSuggestionObserver::class);
        Sale::observe(SalesObserver::class);
        Segment::observe(SegmentObserver::class);
        SupplierRequest::observe(SupplierRequestObserver::class);
        User::observe(UserObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
