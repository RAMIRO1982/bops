<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Certification;
use App\Models\Challenge;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\City;
use App\Models\Client;
use App\Models\Company;
use App\Models\Coverage;
use App\Models\Employee;
use App\Models\Feedback;
use App\Models\Foundation;
use App\Models\Industry;
use App\Models\Keyword;
use App\Models\Need;
use App\Models\Payment;
use App\Models\Product;
use App\Models\RequestSuggestion;
use App\Models\Review;
use App\Models\Sale;
use App\Models\Segment;
use App\Models\SupplierRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Feedback::factory(10)->create();
        $certifications = Certification::factory(5)->create();
        $clients = Client::factory(15)->create();
        $cities = City::factory(10)->create();
        $payments = Payment::factory(3)->create();
        $activities = Activity::factory(5)->create();
        $coverages = Coverage::all();
        $products = Product::factory(10)->create();
        $industries = Industry::factory(3)->create();
        $segments = Segment::factory(25)->recycle($industries)->hasKeywords(5)->create();
        Company::factory(8)->unconfirmed()->create();

        $confirmedCompanies = Company::factory(8)
            ->confirmed()
            ->create()
            ->each(function ($company) use ($certifications, $clients, $cities, $payments, $activities, $segments, $coverages, $products) {

                $company->certifications()->attach(
                    $certifications->random(rand(1, 5))->pluck('id')->toArray()
                );

                $company->clients()->attach(
                    $clients->random(rand(1, 5))->pluck('id')->toArray()
                );

                $company->locations()->attach(
                    $cities->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->buyerPaymentTerms()->attach(
                    $payments->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->sellerPaymentTerms()->attach(
                    $payments->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->activities()->attach(
                    $activities->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->segments()->attach(
                    $segments->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->coverages()->attach(
                    $coverages->random(rand(1, 3))->pluck('id')->toArray()
                );

                $company->products()->attach(
                    $products->random(rand(1, 3))->pluck('id')->toArray()
                );
            });



        $buyerNeeds = Need::factory()->buyer()->create();
        $sellerNeeds = Need::factory()->seller()->create();

        $buyers = User::factory(5)
            ->recycle($confirmedCompanies)
            ->recycle($cities)
            ->recycle($buyerNeeds)
            ->create();

        $sellers = User::factory(5)
            ->recycle($confirmedCompanies)
            ->recycle($cities)
            ->recycle($sellerNeeds)
            ->create();

        $users = $buyers->merge($sellers);
        $confirmedCompanies
            ->each(function ($company) use ($users) {
                $company->update(['user_id' => $users->random()->id]);
            });

        SupplierRequest::factory(10)
            ->recycle($buyers)
            ->create()
            ->each(function ($supplierRequest) use ($segments, $activities, $coverages, $sellers, $confirmedCompanies) {
                $supplierRequest->segments()->attach(
                    $segments->random(rand(1, 3))->pluck('id')->toArray()
                );

                $supplierRequest->activities()->attach(
                    $activities->random(rand(1, 3))->pluck('id')->toArray()
                );

                $supplierRequest->coverages()->attach(
                    $coverages->random(rand(1, 3))->pluck('id')->toArray()
                );

                $supplierRequest->suggestions()->saveMany(
                    RequestSuggestion::factory(30)->recycle($sellers)->recycle($confirmedCompanies)->create()
                );
            });

        Chat::factory(5)
            ->create()
            ->each(function ($chat) use ($buyers) {
                $chat->users()->attach(
                    $buyers->random(2)->pluck('id')->toArray()
                );

                ChatMessage::factory(10)
                    ->recycle($buyers)
                    ->recycle($chat)
                    ->create();
            });

        $buyers[0]->update([
            'name' => 'Ramiro Martin',
            'lastname' => 'Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => 'password'
        ]);

        $sellers[0]->update([
            'name' => 'Andrés',
            'lastname' => 'Rojas',
            'email' => 'contactoproveedor@bops.com.co',
            'password' => 'password'
        ]);

        Review::factory(25)
            ->recycle($buyers)
            ->recycle($confirmedCompanies)
            ->create();

        $foundationOne = Foundation::factory()->create([
            'description' => '0 a 2 años',
            'order' => 0,
        ]);

        $foundationOne->searchConditions()
            ->create([
                'condition' => '<= 2',
            ]);

        $foundationTwo = Foundation::factory()->create([
            'description' => '3 a 5 años',
            'order' => 1,
        ]);

        $foundationTwo->searchConditions()
            ->create([
                'condition' => '>= 3',
            ]);

        $foundationTwo->searchConditions()
            ->create([
                'condition' => '<= 5',
            ]);

        $foundationThree = Foundation::factory()->create([
            'description' => 'Más de 20 años',
            'order' => 4,
        ]);

        $foundationThree->searchConditions()
            ->create([
                'condition' => '> 20',
            ]);

        $saleOne = Sale::factory()->create([
            'description' => '50 Mil a 500 Mil',
            'order' => 0,
        ]);

        $saleOne->searchConditions()
            ->create([
                'condition' => '>= 50000',
            ]);

        $saleOne->searchConditions()
            ->create([
                'condition' => '<= 500000',
            ]);

        $saleTwo = Sale::factory()->create([
            'description' => '500 Mil a 1 Millón',
            'order' => 1,
        ]);

        $saleTwo->searchConditions()
            ->create([
                'condition' => '<= 1000000',
            ]);

        $saleTwo->searchConditions()
            ->create([
                'condition' => '>= 500000',
            ]);

        $saleThree = Sale::factory()->create([
            'description' => 'Más de 10 Millones',
            'order' => 4,
        ]);

        $saleThree->searchConditions()
            ->create([
                'condition' => '> 10000000',
            ]);

        $employeeOne = Employee::factory()->create([
            'description' => '1 a 10',
            'order' => 0,
        ]);

        $employeeOne->searchConditions()
            ->create([
                'condition' => '<= 10',
            ]);

        $employeeTwo = Employee::factory()->create([
            'description' => '11 a 50',
            'order' => 1,
        ]);

        $employeeTwo->searchConditions()
            ->create([
                'condition' => '> 10',
            ]);

        $employeeTwo->searchConditions()
            ->create([
                'condition' => '<= 50',
            ]);

        $employeeThree = Employee::factory()->create([
            'description' => 'Más de 1000',
            'order' => 4,
        ]);

        $employeeThree->searchConditions()
            ->create([
                'condition' => '> 1000',
            ]);
    }
}
