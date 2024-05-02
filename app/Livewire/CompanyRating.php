<?php

namespace App\Livewire;

use App\Models\Company;
use App\Models\Rating;
use Livewire\Component;

class CompanyRating extends Component
{
    public $userRating = null;
    public $company;

    public function mount(Company $company, $userRatings = null): void
    {
        if(isset($userRatings)) {
            $userRating = $userRatings->where('company_id', $company->id)->first();
            $this->userRating = $userRating?->rating;
        }

        $this->company = $company;
    }

    public function rate($rating): void
    {
        Rating::updateOrInsert(
            ['company_id' => $this->company->id, 'user_id' => auth()->id()],
            ['rating' => $rating]
        );

        $this->userRating = $rating;
    }

    public function render()
    {
        $companyRating = $this->company->refresh()->getRating();
        $stars = $this->userRating ?? $companyRating;
        $starColor = isset($this->userRating) ? '#38BDF8' : '#f7da47';
        $starBorderColor = isset($this->userRating) ? '#1095ce' : '#938d13';

        return view('livewire.company-rating', compact('stars', 'starColor', 'starBorderColor', 'companyRating'));
    }

}
