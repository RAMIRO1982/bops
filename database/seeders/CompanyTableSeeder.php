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
        $companies = Company::factory()
            ->count(8)
            ->create([
                'confirmed' => true,
            ]);

        $needs = Need::factory()->count(2)->create();
        $cities = City::factory()->count(2)->create();

        $users = User::factory()->count(10)->create([
            'company_id' => $companies[0]->id,
            'need_id' => $needs[0]->id,
            'city_id' => $cities[0]->id,
        ]);

        SupplierRequest::factory()->count(3)->create([
            'user_id' => $users[1]->id,
        ]);

        $chat = Chat::factory()->create();
        $chat->users()->attach([$users[0]->id, $users[1]->id]);
        ChatMessage::factory()->count(3)->create([
            'chat_id' => $chat->id,
            'user_id' => $users[0]->id,
            'created_at' => now()->subMinutes(3),
        ]);

        ChatMessage::factory()->count(3)->create([
            'chat_id' => $chat->id,
            'user_id' => $users[1]->id,
            'created_at' => now()->subMinutes(2),
        ]);

        ChatMessage::factory()->count(3)->create([
            'chat_id' => $chat->id,
            'user_id' => $users[0]->id,
            'created_at' => now()->subMinutes(1),
        ]);

        ChatMessage::factory()->count(3)->create([
            'chat_id' => $chat->id,
            'user_id' => $users[1]->id,
            'created_at' => now(),
        ]);

        $users[0]->update([
            'name' => 'Ramiro Rimoldi',
            'email' => 'ramirorimoldi@gmail.com',
            'password' => 'password'
        ]);

        $supplierRequests = SupplierRequest::factory()->count(8)->create([
            'user_id' => $users[0]->id,
        ]);

        $supplierRequests->each(function ($supplierRequest) use ($users) {
            RequestSuggestion::factory()->count(3)->create([
                'supplier_request_id' => $supplierRequest->id,
                'user_id' => $users[1]->id,
            ]);
        });

        $companies->each(function ($company, $i) use ($users, $cities, $supplierRequests) {

            $users->each(function ($user) use ($company) {
                Review::factory()->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                ]);
            });

            $certifications = Certification::factory()->count(3)->create();
            $certifications->each(function ($certification) use ($company) {
                $company->certifications()->attach($certification);
            });

            $products = Product::factory()->count(2)->create();
            $products->each(function ($product) use ($company) {
                $company->products()->attach($product);
            });

            $clients = Client::factory()->count(2)->create();
            $clients->each(function ($client) use ($company) {
                $company->clients()->attach($client);
            });

            $industry = Industry::factory()->create();
            $segments = Segment::factory()->count(3)->create([
                'industry_id' => $industry->id,
            ]);
            $segments->each(function ($segment) use ($company, $supplierRequests, $i) {
                $keywords = Keyword::factory()->count(2)->create();
                $segment->keywords()->attach($keywords[0]);
                $segment->keywords()->attach($keywords[1]);

                $company->segments()->attach($segment);
                $supplierRequests[$i]->segments()->attach($segment);
            });

            $payments = Payment::factory()->count(3)->create();
            $payments->each(function ($payment) use ($company) {
                $company->payments()->attach($payment);
            });

            $activities = Activity::factory()->count(2)->create();
            $activities->each(function ($activity) use ($company, $supplierRequests, $i) {
                $company->activities()->attach($activity);
                $supplierRequests[$i]->activities()->attach($activity);
            });

            $businessChallenges = Challenge::factory()->create([
                'type' => 'business',
            ]);
            $company->challenges()->attach($businessChallenges);

            $purchasingChallenges = Challenge::factory()->create([
                'type' => 'purchasing',
            ]);
            $company->challenges()->attach($purchasingChallenges);

            $salesChallenges = Challenge::factory()->create([
                'type' => 'sales',
            ]);
            $company->challenges()->attach($salesChallenges);
        });

        foreach ($companies as $i => $company) {
            if (!isset($cityIndex) || $cityIndex === 1) {
                $cityIndex = 0;
            } else {
                $cityIndex = 1;
            }

            $company->locations()->attach($cities[$cityIndex]);
            $cityCoverage = Coverage::where('coverageable_id', $cities[$cityIndex]->id)
                ->city()
                ->first();

            $company->coverages()->attach($cityCoverage);
            $supplierRequests[$i]->coverages()->attach($cityCoverage);

            $countryCoverage = Coverage::where('coverageable_id', $cities[$cityIndex]->country_id)
                ->country()
                ->first();

            $company->coverages()->attach($countryCoverage);
            $supplierRequests[$i]->coverages()->attach($countryCoverage);

            $continentCoverage = Coverage::where('coverageable_id', $cities[$cityIndex]->country->continent_id)
                ->continent()
                ->first();

            $company->coverages()->attach($continentCoverage);
            $supplierRequests[$i]->coverages()->attach($continentCoverage);
        }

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
