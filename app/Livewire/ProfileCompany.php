<?php

namespace App\Livewire;

use App\Livewire\Forms\ProfileCompanyForm;
use App\Models\Activity;
use App\Models\Certification;
use App\Models\Challenge;
use App\Models\City;
use App\Models\Client;
use App\Models\Coverage;
use App\Models\Industry;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Segment;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileCompany extends Component
{
    use WithFileUploads;

    public ProfileCompanyForm $form;
    public $industries;
    public $segments;
    public $activities;
    public $locations;
    public $coverages;
    public $products;
    public $clients;
    public $businessChallenges;
    public $purchasingChallenges;
    public $salesChallenges;
    public $certifications;
    public $payments;
    public $purchasingSegments;

    public function mount(): void
    {   $this->form->setCompany(auth()->user()->company);
        $this->industries = Industry::orderBy('name')->get();

        $this->segments = Segment::query()->industry($this->form->industry)->orderBy('name')->get();

        $this->activities = Activity::orderBy('description')->get()->map(function ($activity) {
            return [
                'id' => $activity->id,
                'name' => $activity->description,
            ];
        });

        $this->locations = City::orderBy('name')
            ->get()
            ->map(function ($city) {
                return [
                    'id' => $city->id,
                    'name' => $city->getNameWithCountry(),
                ];
            });

        $this->coverages = Coverage::with('coverageable')
            ->get()
            ->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'name' => ($coverage->coverageable_type == City::class) ? $coverage->coverageable->getNameWithCountry() : $coverage->coverageable->name,
                ];
            });

        $this->products = Product::orderBy('description')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->description,
                ];
            });

        $this->clients = Client::orderBy('name')
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'name' => addslashes($client->name),
                ];
            });

        $this->businessChallenges = Challenge::where('type', 'business')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });

        $this->purchasingChallenges = Challenge::where('type', 'purchasing')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });

        $this->salesChallenges = Challenge::where('type', 'sales')
            ->get()
            ->map(function ($challenge) {
                return [
                    'id' => $challenge->id,
                    'name' => $challenge->description,
                ];
            });

        $this->certifications = Certification::all();

        $this->payments = Payment::all()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'name' => $payment->detail,
                ];
            });

        $this->purchasingSegments = Segment::orderBy('name')->get();
    }

    #[On('add-segments')]
    public function addSegments($id): void
    {
        $this->form->addSegment($id);
    }

    public function updateSegments(): void
    {
        $this->form->removeSegments();
        $this->segments = Segment::query()->industry($this->form->industry)->orderBy('name')->get();
        $this->dispatch('update-segments', $this->segments);
    }

    #[On('remove-segments')]
    public function removeSegments(): void
    {
        $this->form->removeSegments();
    }

    #[On('add-activities')]
    public function addActivities($id): void
    {
        $this->form->addActivity($id);
    }

    #[On('remove-activities')]
    public function removeActivities(): void
    {
        $this->form->removeActivities();
    }

    #[On('add-locations')]
    public function addLocations($id): void
    {
        $this->form->addLocation($id);
    }

    #[On('remove-locations')]
    public function removeLocations(): void
    {
        $this->form->removeLocations();
    }
    #[On('add-coverages')]
    public function addCoverages($id): void
    {
        $this->form->addCoverage($id);
    }

    #[On('remove-coverages')]
    public function removeCoverages(): void
    {
        $this->form->removeCoverages();
    }

    #[On('add-clients')]
    public function addClients($id): void
    {
        $this->form->addClient($id);
    }

    #[On('remove-clients')]
    public function removeClients(): void
    {
        $this->form->removeClients();
    }

    #[On('add-products')]
    public function addProducts($id): void
    {
        $this->form->addProduct($id);
    }

    #[On('remove-products')]
    public function removeProducts(): void
    {
        $this->form->removeProducts();
    }

    #[On('add-business_challenges')]
    public function addBusinessChallenges($id): void
    {
        $this->form->addBusinessChallenge($id);
    }

    #[On('remove-business_challenges')]
    public function removeBusinessChallenges(): void
    {
        $this->form->removeBusinessChallenges();
    }

    #[On('add-purchasing_challenges')]
    public function addPurchasingChallenges($id): void
    {
        $this->form->addPurchasingChallenge($id);
    }

    #[On('remove-purchasing_challenges')]
    public function removePurchasingChallenges(): void
    {
        $this->form->removePurchasingChallenges();
    }

    #[On('add-sales_challenges')]
    public function addSalesChallenges($id): void
    {
        $this->form->addSalesChallenge($id);
    }

    #[On('remove-sales_challenges')]
    public function removeSalesChallenges(): void
    {
        $this->form->removeSalesChallenges();
    }

    #[On('add-certifications')]
    public function addCertifications($id): void
    {
        $this->form->addCertification($id);
    }

    #[On('remove-certifications')]
    public function removeCertifications(): void
    {
        $this->form->removeCertifications();
    }

    #[On('add-payments')]
    public function addPayments($id): void
    {
        $this->form->addPayment($id);
    }

    #[On('remove-payments')]
    public function removePayments(): void
    {
        $this->form->removePayments();
    }

    #[On('add-purchasing-segments')]
    public function addPurchasingSegments($id): void
    {
        $this->form->addPurchasingSegment($id);
    }

    #[On('remove-purchasing-segments')]
    public function removePurchasingSegments(): void
    {
        $this->form->removePurchasingSegments();
    }

    public function save(): void
    {
        $this->form->updateCompany();
        $this->dispatch('saved');
    }

    public function render()
    {
        return view('livewire.profile-company');
    }
}
